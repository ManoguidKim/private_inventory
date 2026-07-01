<?php

namespace App\Livewire\Supplies\Transaction\StockReturn;

use App\Models\Supplies\StockIssuance;
use App\Models\Supplies\StockReturn;
use App\Models\Supplies\StockReturnItem;
use App\Models\Supplies\StockTransaction;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;

class StockReturnLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $warehouseFilter = '';

    public bool $hasWarehouseId = false;
    public ?int $assignedWarehouseId = null;

    public bool $showModal = false;
    public bool $showViewModal = false;

    public ?StockReturn $viewingReturn = null;

    public string $warehouse_id = '';
    public string $stock_issuance_id = '';
    public string $return_date = '';
    public ?string $remarks = null;

    public array $items = [];

    public function mount(): void
    {
        abort_unless(Auth::user()?->can('stock_return.view'), 403);

        $this->return_date = now()->format('Y-m-d');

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

            'stock_issuance_id' => [
                'required',
                'exists:stock_issuances,id',
            ],

            'return_date' => [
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

            'items.*.quantity_returned' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'items.*.condition' => [
                'required',
                'in:serviceable,unserviceable',
            ],

            'items.*.remarks' => [
                'nullable',
                'string',
            ],
        ];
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
        abort_unless(Auth::user()?->can('stock_return.create'), 403);

        $this->resetForm();

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->showModal = true;
    }

    public function updatedStockIssuanceId(): void
    {
        $this->loadIssuanceItems();
    }

    private function loadIssuanceItems(): void
    {
        $this->items = [];

        if (! $this->stock_issuance_id) {
            return;
        }

        $issuance = StockIssuance::with([
            'warehouse',
            'items.supplyItem',
        ])->find($this->stock_issuance_id);

        if (! $issuance) {
            return;
        }

        if ($issuance->status !== 'released') {
            $this->addError('stock_issuance_id', 'Only released issuances can be returned.');
            return;
        }

        if ($this->hasWarehouseId && (int) $issuance->warehouse_id !== (int) $this->assignedWarehouseId) {
            $this->addError('stock_issuance_id', 'This issuance does not belong to your assigned warehouse.');
            return;
        }

        $this->warehouse_id = (string) $issuance->warehouse_id;

        foreach ($issuance->items as $issuanceItem) {
            $alreadyReturned = StockReturnItem::whereHas('stockReturn', function ($query) use ($issuance) {
                $query->where('stock_issuance_id', $issuance->id);
            })
                ->where('supply_item_id', $issuanceItem->supply_item_id)
                ->sum('quantity_returned');

            $remaining = max(0, (int) $issuanceItem->quantity_issued - (int) $alreadyReturned);

            $this->items[] = [
                'supply_item_id' => $issuanceItem->supply_item_id,
                'item_code' => $issuanceItem->supplyItem?->item_code,
                'item_name' => $issuanceItem->supplyItem?->name,
                'quantity_issued' => (int) $issuanceItem->quantity_issued,
                'already_returned' => (int) $alreadyReturned,
                'remaining' => $remaining,
                'quantity_returned' => 0,
                'condition' => 'serviceable',
                'remarks' => null,
            ];
        }
    }

    public function save(): void
    {
        abort_unless(Auth::user()?->can('stock_return.create'), 403);

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $validated = $this->validate();

        if (! $this->validateReturnQuantities()) {
            return;
        }

        $issuance = StockIssuance::with([
            'items.supplyItem',
        ])->findOrFail($validated['stock_issuance_id']);

        if ($issuance->status !== 'released') {
            session()->flash('error', 'Only released issuances can be returned.');
            return;
        }

        if ((int) $issuance->warehouse_id !== (int) $validated['warehouse_id']) {
            session()->flash('error', 'Selected warehouse does not match the original issuance warehouse.');
            return;
        }

        try {
            DB::transaction(function () use ($validated, $issuance) {
                $return = StockReturn::create([
                    'uuid' => (string) Str::uuid(),
                    'return_no' => $this->generateReturnNo(),
                    'warehouse_id' => $validated['warehouse_id'],
                    'stock_issuance_id' => $issuance->id,
                    'received_by' => Auth::id(),
                    'return_date' => $validated['return_date'],
                    'remarks' => $validated['remarks'] ?? null,
                ]);

                foreach ($validated['items'] as $row) {
                    $quantityReturned = (int) ($row['quantity_returned'] ?? 0);

                    if ($quantityReturned <= 0) {
                        continue;
                    }

                    $supplyItemId = (int) $row['supply_item_id'];
                    $condition = $row['condition'];

                    $issuanceItem = $issuance->items
                        ->where('supply_item_id', $supplyItemId)
                        ->first();

                    if (! $issuanceItem) {
                        throw new \Exception('Invalid return item selected.');
                    }

                    $alreadyReturned = StockReturnItem::whereHas('stockReturn', function ($query) use ($issuance) {
                        $query->where('stock_issuance_id', $issuance->id);
                    })
                        ->where('supply_item_id', $supplyItemId)
                        ->sum('quantity_returned');

                    $remaining = max(0, (int) $issuanceItem->quantity_issued - (int) $alreadyReturned);

                    if ($quantityReturned > $remaining) {
                        $itemName = $issuanceItem->supplyItem?->name ?? 'selected item';

                        throw new \Exception("Return quantity for {$itemName} exceeds remaining returnable quantity.");
                    }

                    StockReturnItem::create([
                        'stock_return_id' => $return->id,
                        'supply_item_id' => $supplyItemId,
                        'quantity_returned' => $quantityReturned,
                        'condition' => $condition,
                        'remarks' => $row['remarks'] ?? null,
                    ]);

                    /**
                     * Only serviceable items go back to warehouse stock.
                     */
                    if ($condition === 'serviceable') {
                        $stock = WarehouseStock::firstOrCreate(
                            [
                                'warehouse_id' => $issuance->warehouse_id,
                                'supply_item_id' => $supplyItemId,
                            ],
                            [
                                'quantity' => 0,
                            ]
                        );

                        $before = (int) $stock->quantity;
                        $after = $before + $quantityReturned;

                        $stock->increment('quantity', $quantityReturned);

                        StockTransaction::create([
                            'warehouse_id' => $issuance->warehouse_id,
                            'supply_item_id' => $supplyItemId,
                            'performed_by' => Auth::id(),
                            'transaction_type' => 'return',
                            'quantity' => $quantityReturned,
                            'balance_before' => $before,
                            'balance_after' => $after,
                            'reference_type' => StockReturn::class,
                            'reference_id' => $return->id,
                        ]);
                    }
                }
            });

            session()->flash('success', 'Stock return recorded successfully.');

            $this->showModal = false;
            $this->resetForm();
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    private function validateReturnQuantities(): bool
    {
        $hasReturnQuantity = false;

        foreach ($this->items as $index => $row) {
            $quantityReturned = (int) ($row['quantity_returned'] ?? 0);
            $remaining = (int) ($row['remaining'] ?? 0);

            if ($quantityReturned > 0) {
                $hasReturnQuantity = true;
            }

            if ($quantityReturned > $remaining) {
                $this->addError("items.{$index}.quantity_returned", 'Return quantity exceeds remaining quantity.');
                return false;
            }
        }

        if (! $hasReturnQuantity) {
            $this->addError('items', 'Enter at least one return quantity.');
            return false;
        }

        return true;
    }

    public function viewReturn(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_return.view'), 403);

        $return = StockReturn::with([
            'warehouse',
            'stockIssuance',
            'receivedBy',
            'items.supplyItem.category',
        ])->findOrFail($id);

        if (! $this->canViewReturn($return)) {
            session()->flash('error', 'You are not allowed to view this return record.');
            return;
        }

        $this->viewingReturn = $return;
        $this->showViewModal = true;
    }

    public function delete(int $id): void
    {
        abort_unless(Auth::user()?->can('stock_return.delete'), 403);

        $return = StockReturn::with('items')->findOrFail($id);

        if (! $this->canViewReturn($return)) {
            session()->flash('error', 'You are not allowed to delete this return record.');
            return;
        }

        $hasServiceable = $return->items()
            ->where('condition', 'serviceable')
            ->exists();

        if ($hasServiceable) {
            session()->flash('error', 'Serviceable returns already affected stock. Use stock adjustment/reversal instead.');
            return;
        }

        $return->delete();

        session()->flash('success', 'Stock return deleted successfully.');
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function closeViewModal(): void
    {
        $this->showViewModal = false;
        $this->viewingReturn = null;
    }

    private function resetForm(): void
    {
        $this->reset([
            'warehouse_id',
            'stock_issuance_id',
            'remarks',
            'items',
        ]);

        $this->return_date = now()->format('Y-m-d');

        if ($this->hasWarehouseId && $this->assignedWarehouseId) {
            $this->warehouse_id = (string) $this->assignedWarehouseId;
        }

        $this->items = [];

        $this->resetValidation();
    }

    private function generateReturnNo(): string
    {
        $year = now()->format('Y');

        $lastReturn = StockReturn::whereYear('created_at', $year)
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastReturn
            ? ((int) substr($lastReturn->return_no, -5)) + 1
            : 1;

        return 'RET-' . $year . '-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
    }

    private function canViewReturn(StockReturn $return): bool
    {
        if (Auth::user()?->can('stock_return.view_any')) {
            return true;
        }

        if ((int) $return->received_by === (int) Auth::id()) {
            return true;
        }

        if (! $this->assignedWarehouseId) {
            return false;
        }

        return (int) $return->warehouse_id === (int) $this->assignedWarehouseId;
    }

    private function returnBaseQuery()
    {
        return StockReturn::query()
            ->with([
                'warehouse',
                'stockIssuance',
                'receivedBy',
                'items.supplyItem',
            ])
            ->when(! Auth::user()?->can('stock_return.view_any'), function ($query) {
                $query->where(function ($q) {
                    $q->where('received_by', Auth::id());

                    if ($this->assignedWarehouseId) {
                        $q->orWhere('warehouse_id', $this->assignedWarehouseId);
                    }
                });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('return_no', 'like', '%' . $this->search . '%')
                        ->orWhereHas('stockIssuance', function ($issuanceQuery) {
                            $issuanceQuery->where('issuance_no', 'like', '%' . $this->search . '%')
                                ->orWhere('issued_to', 'like', '%' . $this->search . '%')
                                ->orWhere('purpose', 'like', '%' . $this->search . '%');
                        })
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

    public function render()
    {
        $baseQuery = $this->returnBaseQuery();

        $returns = (clone $baseQuery)
            ->latest()
            ->paginate(10);

        $returnIds = (clone $baseQuery)
            ->pluck('stock_returns.id');

        return view('livewire.supplies.transaction.stock-return.stock-return-livewire', [
            'returns' => $returns,

            'warehouses' => Warehouse::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'releasedIssuances' => StockIssuance::with('warehouse')
                ->where('status', 'released')
                ->when($this->hasWarehouseId, function ($query) {
                    $query->where('warehouse_id', $this->assignedWarehouseId);
                })
                ->latest()
                ->get(),

            'totalReturns' => (clone $baseQuery)->count(),

            'serviceableQty' => StockReturnItem::whereIn('stock_return_id', $returnIds)
                ->where('condition', 'serviceable')
                ->sum('quantity_returned'),

            'nonServiceableQty' => StockReturnItem::whereIn('stock_return_id', $returnIds)
                ->where('condition', 'unserviceable')
                ->sum('quantity_returned'),

            'totalReturnedQty' => StockReturnItem::whereIn('stock_return_id', $returnIds)
                ->sum('quantity_returned'),
        ]);
    }
}
