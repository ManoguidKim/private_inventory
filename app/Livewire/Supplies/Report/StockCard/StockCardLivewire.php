<?php

namespace App\Livewire\Supplies\Report\StockCard;

use App\Models\Supplies\StockTransaction;
use App\Models\Supplies\SupplyItem;
use App\Models\Supplies\Warehouse;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class StockCardLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $warehouseFilter = '';
    public string $supplyItemFilter = '';
    public string $transactionTypeFilter = '';
    public string $dateFrom = '';
    public string $dateTo = '';

    public bool $hasWarehouseId = false;
    public ?int $assignedWarehouseId = null;

    public function mount(): void
    {
        abort_unless(Auth::user()?->can('stock_card.view'), 403);

        $warehouseId = Auth::user()?->warehouse_id;

        $this->assignedWarehouseId = $warehouseId ? (int) $warehouseId : null;
        $this->hasWarehouseId = ! is_null($this->assignedWarehouseId);

        if ($this->hasWarehouseId && ! Auth::user()?->can('stock_card.view_any')) {
            $this->warehouseFilter = (string) $this->assignedWarehouseId;
        }

        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingWarehouseFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSupplyItemFilter(): void
    {
        $this->resetPage();
    }

    public function updatingTransactionTypeFilter(): void
    {
        $this->resetPage();
    }

    public function updatingDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatingDateTo(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->reset([
            'search',
            'supplyItemFilter',
            'transactionTypeFilter',
        ]);

        $this->dateFrom = now()->startOfMonth()->format('Y-m-d');
        $this->dateTo = now()->format('Y-m-d');

        if ($this->hasWarehouseId && ! Auth::user()?->can('stock_card.view_any')) {
            $this->warehouseFilter = (string) $this->assignedWarehouseId;
        } else {
            $this->warehouseFilter = '';
        }

        $this->resetPage();
    }

    private function stockCardQuery()
    {
        return StockTransaction::query()
            ->with([
                'warehouse',
                'supplyItem.category',
                'performedBy',
                'reference',
            ])

            ->when(! Auth::user()?->can('stock_card.view_any'), function ($query) {
                if ($this->assignedWarehouseId) {
                    $query->where('warehouse_id', $this->assignedWarehouseId);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })

            ->when($this->warehouseFilter, function ($query) {
                $query->where('warehouse_id', $this->warehouseFilter);
            })

            ->when($this->supplyItemFilter, function ($query) {
                $query->where('supply_item_id', $this->supplyItemFilter);
            })

            ->when($this->transactionTypeFilter, function ($query) {
                $query->where('transaction_type', $this->transactionTypeFilter);
            })

            ->when($this->dateFrom, function ($query) {
                $query->whereDate('transacted_at', '>=', $this->dateFrom);
            })

            ->when($this->dateTo, function ($query) {
                $query->whereDate('transacted_at', '<=', $this->dateTo);
            })

            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('transaction_type', 'like', '%' . $this->search . '%')
                        ->orWhere('remarks', 'like', '%' . $this->search . '%')
                        ->orWhereHas('warehouse', function ($warehouseQuery) {
                            $warehouseQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('code', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('supplyItem', function ($itemQuery) {
                            $itemQuery->where('item_code', 'like', '%' . $this->search . '%')
                                ->orWhere('name', 'like', '%' . $this->search . '%')
                                ->orWhere('brand', 'like', '%' . $this->search . '%')
                                ->orWhere('caliber', 'like', '%' . $this->search . '%');
                        })
                        ->orWhereHas('performedBy', function ($userQuery) {
                            $userQuery->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('email', 'like', '%' . $this->search . '%');
                        });
                });
            });
    }

    public function render()
    {
        $baseQuery = $this->stockCardQuery();

        $transactions = (clone $baseQuery)
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->paginate(15);

        $stockIn = (clone $baseQuery)
            ->where('quantity', '>', 0)
            ->sum('quantity');

        $stockOut = abs((clone $baseQuery)
            ->where('quantity', '<', 0)
            ->sum('quantity'));

        $latestTransaction = (clone $baseQuery)
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->first();

        return view('livewire.supplies.report.stock-card.stock-card-livewire', [
            'transactions' => $transactions,

            'warehouses' => Warehouse::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'supplyItems' => SupplyItem::where('is_active', true)
                ->orderBy('name')
                ->get(),

            'totalTransactions' => (clone $baseQuery)->count(),
            'stockIn' => $stockIn,
            'stockOut' => $stockOut,
            'latestBalance' => $latestTransaction?->balance_after ?? 0,
        ]);
    }
}
