<?php

namespace App\Livewire\Supplies\WarehouseStock;

use App\Models\Supplies\SupplyCategory;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseCriticalStockLivewire extends Component
{
    use WithPagination;

    public string $search = '';
    public string $categoryFilter = '';
    public string $warehouseFilter = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function updatingWarehouseFilter(): void
    {
        $this->resetPage();
    }

    private function criticalStockQuery()
    {
        return WarehouseStock::query()
            ->with([
                'warehouse',
                'supplyItem.category',
            ])
            ->select('warehouse_stocks.*')
            ->join('supply_items', 'supply_items.id', '=', 'warehouse_stocks.supply_item_id')
            ->join('warehouses', 'warehouses.id', '=', 'warehouse_stocks.warehouse_id')
            ->leftJoin('supply_categories', 'supply_categories.id', '=', 'supply_items.category_id')
            ->whereColumn('warehouse_stocks.quantity', '<', 'supply_items.reorder_level')
            ->where('supply_items.reorder_level', '>', 0)
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('supply_items.item_code', 'like', '%' . $this->search . '%')
                        ->orWhere('supply_items.name', 'like', '%' . $this->search . '%')
                        ->orWhere('supply_items.brand', 'like', '%' . $this->search . '%')
                        ->orWhere('supply_items.caliber', 'like', '%' . $this->search . '%')
                        ->orWhere('supply_items.bullet_type', 'like', '%' . $this->search . '%')
                        ->orWhere('warehouses.code', 'like', '%' . $this->search . '%')
                        ->orWhere('warehouses.name', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('supply_items.category_id', $this->categoryFilter);
            })
            ->when($this->warehouseFilter, function ($query) {
                $query->where('warehouse_stocks.warehouse_id', $this->warehouseFilter);
            });
    }

    public function render()
    {
        $baseQuery = $this->criticalStockQuery();

        $criticalStocks = (clone $baseQuery)
            ->orderBy('warehouses.name', 'asc')
            ->orderBy('supply_items.name', 'asc')
            ->paginate(30);

        $categories = SupplyCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $warehouses = Warehouse::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('livewire.supplies.warehouse-stock.warehouse-critical-stock-livewire', [
            'criticalStocks' => $criticalStocks,
            'categories' => $categories,
            'warehouses' => $warehouses,

            'criticalCount' => (clone $baseQuery)->count(),

            'outOfStockCount' => (clone $baseQuery)
                ->where('warehouse_stocks.quantity', 0)
                ->count(),

            'affectedItems' => (clone $baseQuery)
                ->distinct('warehouse_stocks.supply_item_id')
                ->count('warehouse_stocks.supply_item_id'),

            'affectedWarehouses' => (clone $baseQuery)
                ->distinct('warehouse_stocks.warehouse_id')
                ->count('warehouse_stocks.warehouse_id'),
        ]);
    }
}
