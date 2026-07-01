<?php

namespace App\Livewire\Supplies\WarehouseStock;

use App\Models\Supplies\SupplyCategory;
use App\Models\Supplies\SupplyItem;
use App\Models\Supplies\Warehouse;
use App\Models\Supplies\WarehouseStock;
use Livewire\Component;
use Livewire\WithPagination;

class WarehouseStockLivewire extends Component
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

    public function render()
    {
        $warehouses = Warehouse::query()
            ->when($this->warehouseFilter, function ($query) {
                $query->where('id', $this->warehouseFilter);
            })
            ->orderBy('name')
            ->get();

        $items = SupplyItem::query()
            ->with('category')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('item_code', 'like', '%' . $this->search . '%')
                        ->orWhere('name', 'like', '%' . $this->search . '%')
                        ->orWhere('brand', 'like', '%' . $this->search . '%')
                        ->orWhere('caliber', 'like', '%' . $this->search . '%')
                        ->orWhere('bullet_type', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->orderBy('name')
            ->paginate(10);

        $itemIds = $items->getCollection()->pluck('id');
        $warehouseIds = $warehouses->pluck('id');

        $stocks = WarehouseStock::query()
            ->whereIn('warehouse_id', $warehouseIds)
            ->whereIn('supply_item_id', $itemIds)
            ->get()
            ->keyBy(function ($stock) {
                return $stock->warehouse_id . '-' . $stock->supply_item_id;
            });

        $lowStockVisible = 0;

        foreach ($warehouses as $warehouse) {
            foreach ($items as $item) {
                $key = $warehouse->id . '-' . $item->id;
                $quantity = (int) ($stocks[$key]->quantity ?? 0);

                if ($item->reorder_level > 0 && $quantity <= $item->reorder_level) {
                    $lowStockVisible++;
                }
            }
        }

        return view('livewire.supplies.warehouse-stock.warehouse-stock-livewire', [
            'warehouses' => $warehouses,
            'allWarehouses' => Warehouse::orderBy('name')->get(),
            'items' => $items,
            'categories' => SupplyCategory::where('is_active', true)->orderBy('name')->get(),
            'stocks' => $stocks,
            'totalWarehouses' => Warehouse::count(),
            'totalItems' => SupplyItem::count(),
            'totalStockQuantity' => WarehouseStock::sum('quantity'),
            'lowStockVisible' => $lowStockVisible,
        ]);
    }
}
