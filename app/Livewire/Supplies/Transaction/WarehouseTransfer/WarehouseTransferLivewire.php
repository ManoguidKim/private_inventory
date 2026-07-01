<?php

namespace App\Livewire\Supplies\Transaction\WarehouseTransfer;

use App\Models\Supplies\SupplyItem;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use App\Models\Supplies\WarehouseTransfer;
use App\Models\Supplies\WarehouseTransferItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseTransferLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $warehouseFilter = '';

    /**
     * Tabs:
     * active          = pending requests sent TO my warehouse for approval
     * your_pending    = pending requests I created
     * approved        = approved requests related to me/my warehouse
     * rejected        = rejected requests related to me/my warehouse
     */
    public string $activeTab = 'active';

    public bool $hasWarehouseId = false;
    public ?int $assignedWarehouseId = null;

    public bool $showModal = false;
    public bool $showViewModal = false;

    public ?int $viewingId = null;
    public ?WarehouseTransfer $viewingTransfer = null;

    public string $from_warehouse_id = '';
    public string $to_warehouse_id = '';
    public string $transfer_date = '';
    public ?string $remarks = null;

    public array $items = [
        [
            'supply_item_id' => '',
            'quantity' => 1,
        ],
    ];

    public function mount(): void
    {
        abort_unless(Auth::user()?->can('transfer.view'), 403);

        $this->transfer_date = now()->format('Y-m-d');

        $warehouseId = Auth::user()?->warehouse_id;

        $this->assignedWarehouseId = $warehouseId ? (int) $warehouseId : null;
        $this->hasWarehouseId = ! is_null($this->assignedWarehouseId);

        if ($this->hasWarehouseId) {
            // Logged-in user's warehouse is the FROM/source warehouse.
            $this->from_warehouse_id = (string) $this->assignedWarehouseId;
        }
    }

    protected function rules(): array
    {
        return [
            'from_warehouse_id' => [
                'required',
                'exists:warehouses,id',
                'different:to_warehouse_id',
            ],

            'to_warehouse_id' => [
                'required',
                'exists:warehouses,id',
            ],

            'transfer_date' => [
                'required',
                'date',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.supply_item_id' => [
                'required',
                'exists:supply_items,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function setTab(string $tab): void
    {
        if (! in_array($tab, ['active', 'your_pending', 'approved', 'rejected'], true)) {
            return;
        }

        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingWarehouseFilter(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        abort_unless(Auth::user()?->can('transfer.create'), 403);

        $this->resetForm();

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            // From Warehouse is locked to logged-in user's assigned warehouse.
            $this->from_warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->showModal = true;
    }

    public function addItemRow(): void
    {
        $this->items[] = [
            'supply_item_id' => '',
            'quantity' => 1,
        ];
    }

    public function removeItemRow(int $index): void
    {
        unset($this->items[$index]);

        $this->items = array_values($this->items);

        if (count($this->items) === 0) {
            $this->addItemRow();
        }
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->can('transfer.create'), 403);

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            // Protect FROM warehouse against browser inspect modification.
            $this->from_warehouse_id = (string) $this->assignedWarehouseId;
        }

        $validated = $this->validate();

        DB::transaction(function () use ($validated) {
            $transfer = WarehouseTransfer::create([
                'transfer_no' => $this->generateTransferNo(),
                'from_warehouse_id' => $validated['from_warehouse_id'],
                'to_warehouse_id' => $validated['to_warehouse_id'],
                'requested_by' => Auth::id(),
                'transfer_date' => $validated['transfer_date'],
                'status' => 'pending',
                'remarks' => $validated['remarks'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                WarehouseTransferItem::create([
                    'warehouse_transfer_id' => $transfer->id,
                    'supply_item_id' => $item['supply_item_id'],
                    'quantity' => $item['quantity'],
                ]);
            }
        });

        session()->flash('success', 'Warehouse transfer request submitted successfully.');

        $this->showModal = false;
        $this->resetForm();
        $this->activeTab = 'your_pending';
    }

    public function viewTransfer(int $id): void
    {
        abort_unless(Auth::user()?->can('transfer.view'), 403);

        $transfer = WarehouseTransfer::with([
            'fromWarehouse',
            'toWarehouse',
            'requestedBy',
            'approvedBy',
            'items.supplyItem.category',
        ])->findOrFail($id);

        if (! $this->canViewTransfer($transfer)) {
            session()->flash('error', 'You are not allowed to view this request.');
            return;
        }

        $this->viewingTransfer = $transfer;
        $this->viewingId = $id;
        $this->showViewModal = true;
    }

    public function approve(int $id): void
    {
        abort_unless(Auth::user()?->can('transfer.approve'), 403);

        $transfer = WarehouseTransfer::with([
            'items.supplyItem',
        ])->findOrFail($id);

        if ($transfer->status !== 'pending') {
            session()->flash('error', 'Only pending transfer requests can be approved.');
            return;
        }

        if (! $this->canActOnTransfer($transfer)) {
            session()->flash('error', 'You are not allowed to approve this request.');
            return;
        }

        try {
            DB::transaction(function () use ($transfer) {
                foreach ($transfer->items as $item) {
                    $fromStock = WarehouseStock::where('warehouse_id', $transfer->from_warehouse_id)
                        ->where('supply_item_id', $item->supply_item_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $fromStock || $fromStock->quantity < $item->quantity) {
                        $itemName = $item->supplyItem?->name ?? 'selected item';

                        throw new \Exception("Insufficient stock for {$itemName}.");
                    }
                }

                foreach ($transfer->items as $item) {
                    $fromStock = WarehouseStock::where('warehouse_id', $transfer->from_warehouse_id)
                        ->where('supply_item_id', $item->supply_item_id)
                        ->lockForUpdate()
                        ->first();

                    $toStock = WarehouseStock::firstOrCreate(
                        [
                            'warehouse_id' => $transfer->to_warehouse_id,
                            'supply_item_id' => $item->supply_item_id,
                        ],
                        [
                            'quantity' => 0,
                        ]
                    );

                    $fromStock->decrement('quantity', $item->quantity);
                    $toStock->increment('quantity', $item->quantity);
                }

                $transfer->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                ]);
            });

            session()->flash('success', 'Transfer request approved. Warehouse stocks were updated.');
            $this->activeTab = 'approved';
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function reject(int $id): void
    {
        abort_unless(Auth::user()?->can('transfer.cancel'), 403);

        $transfer = WarehouseTransfer::findOrFail($id);

        if ($transfer->status !== 'pending') {
            session()->flash('error', 'Only pending transfer requests can be rejected.');
            return;
        }

        if (! $this->canActOnTransfer($transfer)) {
            session()->flash('error', 'You are not allowed to reject this request.');
            return;
        }

        $transfer->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        session()->flash('success', 'Transfer request rejected.');
        $this->activeTab = 'rejected';
    }

    public function cancelOwnRequest(int $id): void
    {
        abort_unless(Auth::user()?->can('transfer.cancel'), 403);

        $transfer = WarehouseTransfer::findOrFail($id);

        if ($transfer->status !== 'pending') {
            session()->flash('error', 'Only pending requests can be cancelled.');
            return;
        }

        if ((int) $transfer->requested_by !== (int) Auth::id() && ! Auth::user()?->can('transfer.view_any')) {
            session()->flash('error', 'You are not allowed to cancel this request.');
            return;
        }

        $transfer->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        session()->flash('success', 'Your transfer request was cancelled.');
        $this->activeTab = 'rejected';
    }

    public function delete(int $id): void
    {
        abort_unless(Auth::user()?->can('transfer.delete'), 403);

        $transfer = WarehouseTransfer::findOrFail($id);

        if ($transfer->status === 'approved') {
            session()->flash('error', 'Approved transfers cannot be deleted.');
            return;
        }

        if ((int) $transfer->requested_by !== (int) Auth::id() && ! Auth::user()?->can('transfer.view_any')) {
            session()->flash('error', 'You are not allowed to delete this request.');
            return;
        }

        $transfer->delete();

        session()->flash('success', 'Transfer request deleted successfully.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function closeViewModal(): void
    {
        $this->showViewModal = false;
        $this->viewingId = null;
        $this->viewingTransfer = null;
    }

    private function resetForm(): void
    {
        $this->reset([
            'from_warehouse_id',
            'to_warehouse_id',
            'remarks',
        ]);

        $this->transfer_date = now()->format('Y-m-d');

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->from_warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->items = [
            [
                'supply_item_id' => '',
                'quantity' => 1,
            ],
        ];

        $this->resetValidation();
    }

    private function generateTransferNo(): string
    {
        $year = now()->format('Y');

        $lastTransfer = WarehouseTransfer::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastTransfer
            ? ((int) substr($lastTransfer->transfer_no, -5)) + 1
            : 1;

        return 'TRF-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    private function canViewTransfer(WarehouseTransfer $transfer): bool
    {
        if (Auth::user()?->can('transfer.view_any')) {
            return true;
        }

        if ((int) $transfer->requested_by === (int) Auth::id()) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        return (int) $transfer->from_warehouse_id === (int) $this->assignedWarehouseId
            || (int) $transfer->to_warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function canActOnTransfer(WarehouseTransfer $transfer): bool
    {
        if (Auth::user()?->can('transfer.view_any')) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        /**
         * Active request is approved/rejected by the destination warehouse.
         */
        return (int) $transfer->to_warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function transferBaseQuery()
    {
        return WarehouseTransfer::query()
            ->with([
                'fromWarehouse',
                'toWarehouse',
                'requestedBy',
                'approvedBy',
                'items.supplyItem',
            ])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('transfer_no', 'like', '%' . $this->search . '%')
                        ->orWhereHas('fromWarehouse', function ($warehouseQuery) {
                            $warehouseQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('code', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('toWarehouse', function ($warehouseQuery) {
                            $warehouseQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('code', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('requestedBy', function ($userQuery) {
                            $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('items.supplyItem', function ($itemQuery) {
                            $itemQuery->where('item_code', 'like', '%' . $this->search . '%')
                                ->orWhere('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->warehouseFilter, function ($query) {
                $query->where(function ($q) {
                    $q->where('from_warehouse_id', $this->warehouseFilter)
                        ->orWhere('to_warehouse_id', $this->warehouseFilter);
                });
            });
    }

    private function applyTabScope($query, string $tab)
    {
        $userId = Auth::id();
        $warehouseId = $this->assignedWarehouseId;
        $canViewAny = Auth::user()?->can('transfer.view_any');

        return match ($tab) {
            'active' => $query
                ->where('status', 'pending')
                ->when(! $canViewAny, function ($q) use ($warehouseId) {
                    $q->where('to_warehouse_id', $warehouseId ?: 0);
                }),

            'your_pending' => $query
                ->where('status', 'pending')
                ->where('requested_by', $userId),

            'approved' => $query
                ->where('status', 'approved')
                ->when(! $canViewAny, function ($q) use ($userId, $warehouseId) {
                    $q->where(function ($sub) use ($userId, $warehouseId) {
                        $sub->where('requested_by', $userId)
                            ->orWhere('from_warehouse_id', $warehouseId ?: 0)
                            ->orWhere('to_warehouse_id', $warehouseId ?: 0);
                    });
                }),

            'rejected' => $query
                ->where('status', 'rejected')
                ->when(! $canViewAny, function ($q) use ($userId, $warehouseId) {
                    $q->where(function ($sub) use ($userId, $warehouseId) {
                        $sub->where('requested_by', $userId)
                            ->orWhere('from_warehouse_id', $warehouseId ?: 0)
                            ->orWhere('to_warehouse_id', $warehouseId ?: 0);
                    });
                }),

            default => $query,
        };
    }

    private function tabCount(string $tab): int
    {
        return $this->applyTabScope($this->transferBaseQuery(), $tab)->count();
    }

    public function render()
    {
        $transfers = $this->applyTabScope($this->transferBaseQuery(), $this->activeTab)
            ->latest()
            ->paginate(10);

        return view('livewire.supplies.transaction.warehouse-transfer.warehouse-transfer-livewire', [
            'transfers' => $transfers,

            'warehouses' => Warehouse::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'supplyItems' => SupplyItem::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'activeCount' => $this->tabCount('active'),
            'yourPendingCount' => $this->tabCount('your_pending'),
            'approvedCount' => $this->tabCount('approved'),
            'rejectedCount' => $this->tabCount('rejected'),

            'totalTransfers' => WarehouseTransfer::count(),
            'pendingTransfers' => WarehouseTransfer::where('status', 'pending')->count(),
            'approvedTransfers' => WarehouseTransfer::where('status', 'approved')->count(),
            'rejectedTransfers' => WarehouseTransfer::where('status', 'rejected')->count(),
        ]);
    }
}
