<?php

namespace App\Livewire\Supplies\Transaction\StockIssuance;

use App\Models\Supplies\StockIssuance;
use App\Models\Supplies\StockIssuanceItem;
use App\Models\Supplies\StockTransaction;
use App\Models\Supplies\SupplyItem;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class StockIssuanceLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $warehouseFilter = '';
    public string $activeTab = 'draft';

    public bool $hasWarehouseId = false;
    public ?int $assignedWarehouseId = null;

    public bool $showModal = false;
    public bool $showViewModal = false;

    public ?StockIssuance $viewingIssuance = null;

    public string $warehouse_id = '';
    public string $issuance_date = '';
    public string $issued_to = '';
    public string $designation = '';
    public string $purpose = '';
    public ?string $remarks = null;

    public array $items = [
        [
            'supply_item_id' => '',
            'quantity_requested' => 1,
        ],
    ];

    public function mount(): void
    {
        abort_unless(Auth::user()?->can('issuance.view'), 403);

        $this->issuance_date = now()->format('Y-m-d');

        $warehouseId = Auth::user()?->warehouse_id;

        $this->assignedWarehouseId = $warehouseId ? (int) $warehouseId : null;
        $this->hasWarehouseId = ! is_null($this->assignedWarehouseId);

        if ($this->hasWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }
    }

    protected function rules(): array
    {
        return [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id',
            ],

            'issuance_date' => [
                'required',
                'date',
            ],

            'issued_to' => [
                'required',
                'string',
                'max:255',
            ],

            'designation' => [
                'nullable',
                'string',
                'max:255',
            ],

            'purpose' => [
                'required',
                'string',
                'max:500',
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
                'distinct',
                'exists:supply_items,id',
            ],

            'items.*.quantity_requested' => [
                'required',
                'integer',
                'min:1',
            ],
        ];
    }

    public function setTab(string $tab): void
    {
        if (! in_array($tab, ['draft', 'pending', 'approved', 'released', 'cancelled'], true)) {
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
        abort_unless(Auth::user()?->can('issuance.create'), 403);

        $this->resetForm();

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->showModal = true;
    }

    public function addItemRow(): void
    {
        $this->items[] = [
            'supply_item_id' => '',
            'quantity_requested' => 1,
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

    public function saveDraft(): void
    {
        $this->storeIssuance('draft');
    }

    public function saveAndSubmit(): void
    {
        $this->storeIssuance('pending');
    }

    private function storeIssuance(string $status): void
    {
        abort_unless(Auth::user()?->can('issuance.create'), 403);

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $validated = $this->validate();

        DB::transaction(function () use ($validated, $status) {
            $issuance = StockIssuance::create([
                'issuance_no' => $this->generateIssuanceNo(),
                'warehouse_id' => $validated['warehouse_id'],
                'issued_by' => Auth::id(),
                'issuance_date' => $validated['issuance_date'],
                'issued_to' => $validated['issued_to'],
                'designation' => $validated['designation'] ?? null,
                'purpose' => $validated['purpose'],
                'status' => $status,
                'remarks' => $validated['remarks'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                StockIssuanceItem::create([
                    'stock_issuance_id' => $issuance->id,
                    'supply_item_id' => $item['supply_item_id'],
                    'quantity_requested' => $item['quantity_requested'],
                    'quantity_issued' => 0,
                ]);
            }
        });

        session()->flash(
            'success',
            $status === 'pending'
                ? 'Stock issuance submitted for approval.'
                : 'Stock issuance saved as draft.'
        );

        $this->showModal = false;
        $this->resetForm();
        $this->activeTab = $status;
    }

    public function submit(int $id): void
    {
        abort_unless(Auth::user()?->can('issuance.create'), 403);

        $issuance = StockIssuance::findOrFail($id);

        if ($issuance->status !== 'draft') {
            session()->flash('error', 'Only draft issuances can be submitted.');
            return;
        }

        if ((int) $issuance->issued_by !== (int) Auth::id() && ! Auth::user()?->can('issuance.view_any')) {
            session()->flash('error', 'You are not allowed to submit this issuance.');
            return;
        }

        $issuance->update([
            'status' => 'pending',
        ]);

        session()->flash('success', 'Stock issuance submitted for approval.');
        $this->activeTab = 'pending';
    }

    public function approve(int $id): void
    {
        abort_unless(Auth::user()?->can('issuance.approve'), 403);

        $issuance = StockIssuance::findOrFail($id);

        if ($issuance->status !== 'pending') {
            session()->flash('error', 'Only pending issuances can be approved.');
            return;
        }

        if (! $this->canActOnIssuance($issuance)) {
            session()->flash('error', 'You are not allowed to approve this issuance.');
            return;
        }

        $issuance->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        session()->flash('success', 'Stock issuance approved.');
        $this->activeTab = 'approved';
    }

    public function release(int $id): void
    {
        abort_unless(Auth::user()?->can('issuance.release'), 403);

        $issuance = StockIssuance::with([
            'items.supplyItem',
        ])->findOrFail($id);

        if ($issuance->status !== 'approved') {
            session()->flash('error', 'Only approved issuances can be released.');
            return;
        }

        if (!$this->canActOnIssuance($issuance)) {
            session()->flash('error', 'You are not allowed to release this issuance.');
            return;
        }

        try {
            DB::transaction(function () use ($issuance) {
                foreach ($issuance->items as $item) {
                    $stock = WarehouseStock::where('warehouse_id', $issuance->warehouse_id)
                        ->where('supply_item_id', $item->supply_item_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $stock || $stock->quantity < $item->quantity_requested) {
                        $itemName = $item->supplyItem?->name ?? 'selected item';

                        throw new \Exception("Insufficient stock for {$itemName}.");
                    }
                }

                foreach ($issuance->items as $item) {
                    $stock = WarehouseStock::where('warehouse_id', $issuance->warehouse_id)
                        ->where('supply_item_id', $item->supply_item_id)
                        ->lockForUpdate()
                        ->first();

                    $before = (int) $stock->quantity;
                    $issuedQty = (int) $item->quantity_requested;
                    $after = $before - $issuedQty;

                    $stock->decrement('quantity', $issuedQty);

                    $item->update([
                        'quantity_issued' => $issuedQty,
                    ]);

                    StockTransaction::create([
                        'warehouse_id' => $issuance->warehouse_id,
                        'supply_item_id' => $item->supply_item_id,
                        'performed_by' => Auth::id(),
                        'transaction_type' => 'issuance',
                        'quantity' => -$issuedQty,
                        'balance_before' => $before,
                        'balance_after' => $after,
                        'reference_type' => StockIssuance::class,
                        'reference_id' => $issuance->id,
                    ]);
                }

                $issuance->update([
                    'status' => 'released',
                    'released_by' => Auth::id(),
                    'released_at' => now(),
                ]);
            });

            session()->flash('success', 'Stock released successfully. Warehouse stock was deducted.');
            $this->activeTab = 'released';
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function cancel(int $id): void
    {
        abort_unless(Auth::user()?->can('issuance.cancel'), 403);

        $issuance = StockIssuance::findOrFail($id);

        if ($issuance->status === 'released') {
            session()->flash('error', 'Released issuances cannot be cancelled.');
            return;
        }

        if (! $this->canViewIssuance($issuance)) {
            session()->flash('error', 'You are not allowed to cancel this issuance.');
            return;
        }

        $issuance->update([
            'status' => 'cancelled',
        ]);

        session()->flash('success', 'Stock issuance cancelled.');
        $this->activeTab = 'cancelled';
    }

    public function delete(int $id): void
    {
        abort_unless(Auth::user()?->can('issuance.delete'), 403);

        $issuance = StockIssuance::findOrFail($id);

        if (in_array($issuance->status, ['approved', 'released'], true)) {
            session()->flash('error', 'Approved or released issuances cannot be deleted.');
            return;
        }

        if ((int) $issuance->issued_by !== (int) Auth::id() && ! Auth::user()?->can('issuance.view_any')) {
            session()->flash('error', 'You are not allowed to delete this issuance.');
            return;
        }

        $issuance->delete();

        session()->flash('success', 'Stock issuance deleted.');
    }

    public function viewIssuance(int $id): void
    {
        abort_unless(Auth::user()?->can('issuance.view'), 403);

        $issuance = StockIssuance::with([
            'warehouse',
            'issuedBy',
            'approvedBy',
            'releasedBy',
            'items.supplyItem.category',
        ])->findOrFail($id);

        if (! $this->canViewIssuance($issuance)) {
            session()->flash('error', 'You are not allowed to view this issuance.');
            return;
        }

        $this->viewingIssuance = $issuance;
        $this->showViewModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function closeViewModal(): void
    {
        $this->showViewModal = false;
        $this->viewingIssuance = null;
    }

    private function resetForm(): void
    {
        $this->reset([
            'warehouse_id',
            'issued_to',
            'designation',
            'purpose',
            'remarks',
        ]);

        $this->issuance_date = now()->format('Y-m-d');

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->items = [
            [
                'supply_item_id' => '',
                'quantity_requested' => 1,
            ],
        ];

        $this->resetValidation();
    }

    private function generateIssuanceNo(): string
    {
        $year = now()->format('Y');

        $lastIssuance = StockIssuance::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastIssuance
            ? ((int) substr($lastIssuance->issuance_no, -5)) + 1
            : 1;

        return 'ISS-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    private function canViewIssuance(StockIssuance $issuance): bool
    {
        if (Auth::user()?->can('issuance.view_any')) {
            return true;
        }

        if ((int) $issuance->issued_by === (int) Auth::id()) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        return (int) $issuance->warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function canActOnIssuance(StockIssuance $issuance): bool
    {
        if (Auth::user()?->can('issuance.view_any')) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        return (int) $issuance->warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function issuanceBaseQuery()
    {
        return StockIssuance::query()
            ->with([
                'warehouse',
                'issuedBy',
                'approvedBy',
                'releasedBy',
                'items.supplyItem',
            ])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('issuance_no', 'like', '%' . $this->search . '%')
                        ->orWhere('issued_to', 'like', '%' . $this->search . '%')
                        ->orWhere('designation', 'like', '%' . $this->search . '%')
                        ->orWhere('purpose', 'like', '%' . $this->search . '%')
                        ->orWhereHas('warehouse', function ($warehouseQuery) {
                            $warehouseQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('code', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('items.supplyItem', function ($itemQuery) {
                            $itemQuery->where('item_code', 'like', '%' . $this->search . '%')
                                ->orWhere('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->warehouseFilter, function ($query) {
                $query->where('warehouse_id', $this->warehouseFilter);
            });
    }

    private function applyTabScope($query, string $tab)
    {
        $userId = Auth::id();
        $warehouseId = $this->assignedWarehouseId;
        $canViewAny = Auth::user()?->can('issuance.view_any');

        return match ($tab) {
            'draft' => $query
                ->where('status', 'draft')
                ->when(! $canViewAny, function ($q) use ($userId) {
                    $q->where('issued_by', $userId);
                }),

            'pending' => $query
                ->where('status', 'pending')
                ->when(! $canViewAny, function ($q) use ($userId, $warehouseId) {
                    $q->where(function ($sub) use ($userId, $warehouseId) {
                        $sub->where('issued_by', $userId)
                            ->orWhere('warehouse_id', $warehouseId ?: 0);
                    });
                }),

            'approved' => $query
                ->where('status', 'approved')
                ->when(! $canViewAny, function ($q) use ($userId, $warehouseId) {
                    $q->where(function ($sub) use ($userId, $warehouseId) {
                        $sub->where('issued_by', $userId)
                            ->orWhere('warehouse_id', $warehouseId ?: 0);
                    });
                }),

            'released' => $query
                ->where('status', 'released')
                ->when(! $canViewAny, function ($q) use ($userId, $warehouseId) {
                    $q->where(function ($sub) use ($userId, $warehouseId) {
                        $sub->where('issued_by', $userId)
                            ->orWhere('warehouse_id', $warehouseId ?: 0);
                    });
                }),

            'cancelled' => $query
                ->where('status', 'cancelled')
                ->when(! $canViewAny, function ($q) use ($userId, $warehouseId) {
                    $q->where(function ($sub) use ($userId, $warehouseId) {
                        $sub->where('issued_by', $userId)
                            ->orWhere('warehouse_id', $warehouseId ?: 0);
                    });
                }),

            default => $query,
        };
    }

    private function tabCount(string $tab): int
    {
        return $this->applyTabScope($this->issuanceBaseQuery(), $tab)->count();
    }

    public function render()
    {
        $issuances = $this->applyTabScope($this->issuanceBaseQuery(), $this->activeTab)
            ->latest()
            ->paginate(10);

        return view('livewire.supplies.transaction.stock-issuance.stock-issuance-livewire', [
            'issuances' => $issuances,

            'warehouses' => Warehouse::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'supplyItems' => SupplyItem::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'draftCount' => $this->tabCount('draft'),
            'pendingCount' => $this->tabCount('pending'),
            'approvedCount' => $this->tabCount('approved'),
            'releasedCount' => $this->tabCount('released'),
            'cancelledCount' => $this->tabCount('cancelled'),

            'totalIssuances' => StockIssuance::count(),
            'totalPending' => StockIssuance::where('status', 'pending')->count(),
            'totalApproved' => StockIssuance::where('status', 'approved')->count(),
            'totalReleased' => StockIssuance::where('status', 'released')->count(),
        ]);
    }
}
