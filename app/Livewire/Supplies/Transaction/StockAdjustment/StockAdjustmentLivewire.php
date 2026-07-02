<?php

namespace App\Livewire\Supplies\Transaction\StockAdjustment;

use App\Models\Supplies\StockAdjustment;
use App\Models\Supplies\StockTransaction;
use App\Models\Supplies\SupplyItem;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class StockAdjustmentLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $warehouseFilter = '';

    public string $activeTab = 'draft';

    public bool $hasWarehouseId = false;
    public ?int $assignedWarehouseId = null;

    public bool $showModal = false;
    public bool $showViewModal = false;

    public ?StockAdjustment $viewingAdjustment = null;

    public string $warehouse_id = '';
    public string $supply_item_id = '';
    public string $type = 'add';
    public string $quantity = '1';
    public string $reason = 'miscount';
    public ?string $remarks = null;

    public int $currentStock = 0;
    public int $previewAfter = 0;

    public function mount(): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.view'), 403);

        $warehouseId = Auth::user()?->warehouse_id;

        $this->assignedWarehouseId = $warehouseId ? (int) $warehouseId : null;
        $this->hasWarehouseId = ! is_null($this->assignedWarehouseId);

        if ($this->hasWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->refreshStockPreview();
    }

    protected function rules(): array
    {
        return [
            'warehouse_id' => [
                'required',
                'exists:warehouses,id',
            ],

            'supply_item_id' => [
                'required',
                'exists:supply_items,id',
            ],

            'type' => [
                'required',
                'in:add,deduct',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'reason' => [
                'required',
                'in:miscount,damage,expired,found,theft_loss,system_error,other',
            ],

            'remarks' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function updated($property): void
    {
        if (in_array($property, ['warehouse_id', 'supply_item_id', 'type', 'quantity'], true)) {
            $this->refreshStockPreview();
        }
    }

    public function setTab(string $tab): void
    {
        if (! in_array($tab, ['draft', 'pending', 'approved', 'rejected'], true)) {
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
        abort_unless(Auth::user()?->can('stock_adjustment.create'), 403);

        $this->resetForm();

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->refreshStockPreview();

        $this->showModal = true;
    }

    public function saveDraft(): void
    {
        $this->storeAdjustment('draft');
    }

    public function saveAndSubmit(): void
    {
        $this->storeAdjustment('pending');
    }

    private function storeAdjustment(string $status): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.create'), 403);

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $validated = $this->validate();

        $snapshot = $this->calculateSnapshot(
            (int) $validated['warehouse_id'],
            (int) $validated['supply_item_id'],
            $validated['type'],
            (int) $validated['quantity']
        );

        if ($snapshot['after'] < 0) {
            session()->flash('error', 'Adjustment will result in negative stock.');
            return;
        }

        StockAdjustment::create([
            'adjustment_no' => $this->generateAdjustmentNo(),
            'warehouse_id' => $validated['warehouse_id'],
            'supply_item_id' => $validated['supply_item_id'],
            'requested_by' => Auth::id(),
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'quantity_before' => $snapshot['before'],
            'quantity_after' => $snapshot['after'],
            'reason' => $validated['reason'],
            'remarks' => $validated['remarks'] ?? null,
            'status' => $status,
        ]);

        session()->flash(
            'success',
            $status === 'pending'
                ? 'Stock adjustment submitted for approval.'
                : 'Stock adjustment saved as draft.'
        );

        $this->showModal = false;
        $this->resetForm();
        $this->activeTab = $status;
    }

    public function submit(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.create'), 403);

        $adjustment = StockAdjustment::findOrFail($id);

        if ($adjustment->status !== 'draft') {
            session()->flash('error', 'Only draft adjustments can be submitted.');
            return;
        }

        if ((int) $adjustment->requested_by !== (int) Auth::id() && ! Auth::user()?->can('stock_adjustment.view_any')) {
            session()->flash('error', 'You are not allowed to submit this adjustment.');
            return;
        }

        $snapshot = $this->calculateSnapshot(
            (int) $adjustment->warehouse_id,
            (int) $adjustment->supply_item_id,
            $adjustment->type,
            (int) $adjustment->quantity
        );

        if ($snapshot['after'] < 0) {
            session()->flash('error', 'Adjustment will result in negative stock.');
            return;
        }

        $adjustment->update([
            'status' => 'pending',
            'quantity_before' => $snapshot['before'],
            'quantity_after' => $snapshot['after'],
        ]);

        session()->flash('success', 'Stock adjustment submitted for approval.');
        $this->activeTab = 'pending';
    }

    public function approve(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.approve'), 403);

        $adjustment = StockAdjustment::with(['warehouse', 'supplyItem'])->findOrFail($id);

        if ($adjustment->status !== 'pending') {
            session()->flash('error', 'Only pending adjustments can be approved.');
            return;
        }

        if (! $this->canActOnAdjustment($adjustment)) {
            session()->flash('error', 'You are not allowed to approve this adjustment.');
            return;
        }

        try {
            DB::transaction(function () use ($adjustment) {
                $stock = WarehouseStock::firstOrCreate(
                    [
                        'warehouse_id' => $adjustment->warehouse_id,
                        'supply_item_id' => $adjustment->supply_item_id,
                    ],
                    [
                        'quantity' => 0,
                    ]
                );

                $stock = WarehouseStock::where('warehouse_id', $adjustment->warehouse_id)
                    ->where('supply_item_id', $adjustment->supply_item_id)
                    ->lockForUpdate()
                    ->first();

                $before = (int) $stock->quantity;
                $quantity = (int) $adjustment->quantity;

                if ($adjustment->type === 'add') {
                    $after = $before + $quantity;
                    $signedQuantity = $quantity;

                    $stock->increment('quantity', $quantity);
                } else {
                    $after = $before - $quantity;
                    $signedQuantity = -$quantity;

                    if ($after < 0) {
                        throw new \Exception('Insufficient stock. Adjustment will result in negative quantity.');
                    }

                    $stock->decrement('quantity', $quantity);
                }

                $adjustment->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'quantity_before' => $before,
                    'quantity_after' => $after,
                    'rejection_reason' => null,
                ]);

                StockTransaction::create([
                    'warehouse_id' => $adjustment->warehouse_id,
                    'supply_item_id' => $adjustment->supply_item_id,
                    'performed_by' => Auth::id(),
                    'transaction_type' => 'adjustment',
                    'quantity' => $signedQuantity,
                    'balance_before' => $before,
                    'balance_after' => $after,
                    'reference_type' => StockAdjustment::class,
                    'reference_id' => $adjustment->id,
                ]);
            });

            session()->flash('success', 'Stock adjustment approved. Warehouse stock was updated.');
            $this->activeTab = 'approved';
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function reject(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.reject'), 403);

        $adjustment = StockAdjustment::findOrFail($id);

        if ($adjustment->status !== 'pending') {
            session()->flash('error', 'Only pending adjustments can be rejected.');
            return;
        }

        if (! $this->canActOnAdjustment($adjustment)) {
            session()->flash('error', 'You are not allowed to reject this adjustment.');
            return;
        }

        $adjustment->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => 'Rejected by approver.',
        ]);

        session()->flash('success', 'Stock adjustment rejected.');
        $this->activeTab = 'rejected';
    }

    public function delete(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.delete'), 403);

        $adjustment = StockAdjustment::findOrFail($id);

        if ($adjustment->status === 'approved') {
            session()->flash('error', 'Approved adjustments cannot be deleted.');
            return;
        }

        if ((int) $adjustment->requested_by !== (int) Auth::id() && ! Auth::user()?->can('stock_adjustment.view_any')) {
            session()->flash('error', 'You are not allowed to delete this adjustment.');
            return;
        }

        $adjustment->delete();

        session()->flash('success', 'Stock adjustment deleted.');
    }

    public function viewAdjustment(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_adjustment.view'), 403);

        $adjustment = StockAdjustment::with([
            'warehouse',
            'supplyItem.category',
            'requestedBy',
            'approvedBy',
        ])->findOrFail($id);

        if (! $this->canViewAdjustment($adjustment)) {
            session()->flash('error', 'You are not allowed to view this adjustment.');
            return;
        }

        $this->viewingAdjustment = $adjustment;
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
        $this->viewingAdjustment = null;
    }

    private function resetForm(): void
    {
        $this->reset([
            'warehouse_id',
            'supply_item_id',
            'type',
            'quantity',
            'reason',
            'remarks',
        ]);

        $this->type = 'add';
        $this->quantity = '1';
        $this->reason = 'miscount';

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->currentStock = 0;
        $this->previewAfter = 0;

        $this->resetValidation();
    }

    private function refreshStockPreview(): void
    {
        $warehouseId = $this->warehouse_id ? (int) $this->warehouse_id : null;
        $supplyItemId = $this->supply_item_id ? (int) $this->supply_item_id : null;
        $quantity = max(0, (int) $this->quantity);

        if (! $warehouseId || ! $supplyItemId) {
            $this->currentStock = 0;
            $this->previewAfter = 0;
            return;
        }

        $stock = WarehouseStock::where('warehouse_id', $warehouseId)
            ->where('supply_item_id', $supplyItemId)
            ->first();

        $this->currentStock = (int) ($stock?->quantity ?? 0);

        $this->previewAfter = $this->type === 'add'
            ? $this->currentStock + $quantity
            : $this->currentStock - $quantity;
    }

    private function calculateSnapshot(int $warehouseId, int $supplyItemId, string $type, int $quantity): array
    {
        $stock = WarehouseStock::where('warehouse_id', $warehouseId)
            ->where('supply_item_id', $supplyItemId)
            ->first();

        $before = (int) ($stock?->quantity ?? 0);

        $after = $type === 'add'
            ? $before + $quantity
            : $before - $quantity;

        return [
            'before' => $before,
            'after' => $after,
        ];
    }

    private function generateAdjustmentNo(): string
    {
        $year = now()->format('Y');

        $lastAdjustment = StockAdjustment::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastAdjustment
            ? ((int) substr($lastAdjustment->adjustment_no, -5)) + 1
            : 1;

        return 'ADJ-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    private function canViewAdjustment(StockAdjustment $adjustment): bool
    {
        if (Auth::user()?->can('stock_adjustment.view_any')) {
            return true;
        }

        if ((int) $adjustment->requested_by === (int) Auth::id()) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        return (int) $adjustment->warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function canActOnAdjustment(StockAdjustment $adjustment): bool
    {
        if (Auth::user()?->can('stock_adjustment.view_any')) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        return (int) $adjustment->warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function adjustmentBaseQuery()
    {
        return StockAdjustment::query()
            ->with([
                'warehouse',
                'supplyItem.category',
                'requestedBy',
                'approvedBy',
            ])
            ->when(! Auth::user()?->can('stock_adjustment.view_any'), function ($query) {
                $query->where(function ($q) {
                    $q->where('requested_by', Auth::id());

                    if ($this->assignedWarehouseId) {
                        $q->orWhere('warehouse_id', $this->assignedWarehouseId);
                    }
                });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('adjustment_no', 'like', '%' . $this->search . '%')
                        ->orWhere('reason', 'like', '%' . $this->search . '%')
                        ->orWhere('remarks', 'like', '%' . $this->search . '%')
                        ->orWhereHas('warehouse', function ($warehouseQuery) {
                            $warehouseQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('code', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('supplyItem', function ($itemQuery) {
                            $itemQuery->where('item_code', 'like', '%' . $this->search . '%')
                                ->orWhere('name', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('requestedBy', function ($userQuery) {
                            $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->warehouseFilter, function ($query) {
                $query->where('warehouse_id', $this->warehouseFilter);
            });
    }

    private function applyTabScope($query, string $tab)
    {
        return match ($tab) {
            'draft' => $query->where('status', 'draft'),
            'pending' => $query->where('status', 'pending'),
            'approved' => $query->where('status', 'approved'),
            'rejected' => $query->where('status', 'rejected'),
            default => $query,
        };
    }

    private function tabCount(string $tab): int
    {
        return $this->applyTabScope($this->adjustmentBaseQuery(), $tab)->count();
    }

    public function render()
    {
        $adjustments = $this->applyTabScope($this->adjustmentBaseQuery(), $this->activeTab)
            ->latest()
            ->paginate(10);

        return view('livewire.supplies.transaction.stock-adjustment.stock-adjustment-livewire', [
            'adjustments' => $adjustments,

            'warehouses' => Warehouse::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'supplyItems' => SupplyItem::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'draftCount' => $this->tabCount('draft'),
            'pendingCount' => $this->tabCount('pending'),
            'approvedCount' => $this->tabCount('approved'),
            'rejectedCount' => $this->tabCount('rejected'),

            'totalAdjustments' => StockAdjustment::count(),
            'totalPending' => StockAdjustment::where('status', 'pending')->count(),
            'totalApproved' => StockAdjustment::where('status', 'approved')->count(),
            'totalRejected' => StockAdjustment::where('status', 'rejected')->count(),
        ]);
    }
}
