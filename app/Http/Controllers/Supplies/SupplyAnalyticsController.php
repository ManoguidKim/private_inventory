<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SupplyAnalyticsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $canViewAnalytics = $user->can('analytics.view') ?? false;
        /*
        |--------------------------------------------------------------------------
        | KPI Summary
        |--------------------------------------------------------------------------
        */

        $totalWarehouses = $this->tableExists('warehouses')
            ? DB::table('warehouses')->count()
            : 0;

        $activeWarehouses = $this->tableExists('warehouses')
            ? DB::table('warehouses')->where('is_active', true)->count()
            : 0;

        $totalSupplyItems = $this->tableExists('supply_items')
            ? DB::table('supply_items')->count()
            : 0;

        $activeSupplyItems = $this->tableExists('supply_items')
            ? DB::table('supply_items')->where('is_active', true)->count()
            : 0;

        $totalStockQuantity = $this->tableExists('warehouse_stocks')
            ? tap(DB::table('warehouse_stocks'), fn($q) => $this->applyWarehouseScope($q))->sum('quantity')
            : 0;

        $totalStockValue = $this->hasTables(['warehouse_stocks', 'supply_items'])
            ? tap(
                DB::table('warehouse_stocks')
                    ->join('supply_items', 'supply_items.id', '=', 'warehouse_stocks.supply_item_id'),
                fn($q) => $this->applyWarehouseScope($q, 'warehouse_stocks.warehouse_id')
            )->sum(DB::raw('warehouse_stocks.quantity * COALESCE(supply_items.unit_cost, 0)'))
            : 0;

        $zeroStockCount = $this->tableExists('warehouse_stocks')
            ? tap(DB::table('warehouse_stocks'), fn($q) => $this->applyWarehouseScope($q))->where('quantity', '<=', 0)->count()
            : 0;

        $criticalStockCount = $this->hasTables(['warehouse_stocks', 'supply_items'])
            ? tap(
                DB::table('warehouse_stocks')
                    ->join('supply_items', 'supply_items.id', '=', 'warehouse_stocks.supply_item_id'),
                fn($q) => $this->applyWarehouseScope($q, 'warehouse_stocks.warehouse_id')
            )
            ->whereColumn('warehouse_stocks.quantity', '<', 'supply_items.reorder_level')
            ->where('supply_items.reorder_level', '>', 0)
            ->count()
            : 0;

        $totalTransactions = $this->tableExists('stock_transactions')
            ? tap(DB::table('stock_transactions'), fn($q) => $this->applyWarehouseScope($q))->count()
            : 0;

        $stockInQty = $this->tableExists('stock_transactions')
            ? tap(DB::table('stock_transactions'), fn($q) => $this->applyWarehouseScope($q))
            ->where('quantity', '>', 0)
            ->sum('quantity')
            : 0;

        $stockOutQty = $this->tableExists('stock_transactions')
            ? abs(tap(DB::table('stock_transactions'), fn($q) => $this->applyWarehouseScope($q))
                ->where('quantity', '<', 0)
                ->sum('quantity'))
            : 0;

        $pendingIssuancesCount = $this->tableExists('stock_issuances')
            ? tap(DB::table('stock_issuances'), fn($q) => $this->applyWarehouseScope($q))
            ->where('status', 'pending')
            ->count()
            : 0;

        $pendingTransfersCount = $this->tableExists('warehouse_transfers')
            ? tap(DB::table('warehouse_transfers'), fn($q) => $this->applyTransferScope($q))
            ->where('status', 'pending')
            ->count()
            : 0;

        $pendingAdjustmentsCount = $this->tableExists('stock_adjustments')
            ? tap(DB::table('stock_adjustments'), fn($q) => $this->applyWarehouseScope($q))
            ->where('status', 'pending')
            ->count()
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Monthly Stock Movement - Last 12 Months
        |--------------------------------------------------------------------------
        */

        $months = collect(range(11, 0))->map(fn($i) => now()->subMonths($i))->values();

        $movementLabels = $months->map(fn($date) => $date->format('M Y'))->toArray();

        $movementIn = [];
        $movementOut = [];
        $movementNet = [];

        foreach ($months as $month) {
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $in = $this->tableExists('stock_transactions')
                ? (int) tap(DB::table('stock_transactions'), fn($q) => $this->applyWarehouseScope($q))
                    ->whereBetween('transacted_at', [$start, $end])
                    ->where('quantity', '>', 0)
                    ->sum('quantity')
                : 0;

            $out = $this->tableExists('stock_transactions')
                ? abs((int) tap(DB::table('stock_transactions'), fn($q) => $this->applyWarehouseScope($q))
                    ->whereBetween('transacted_at', [$start, $end])
                    ->where('quantity', '<', 0)
                    ->sum('quantity'))
                : 0;

            $movementIn[] = $in;
            $movementOut[] = $out;
            $movementNet[] = $in - $out;
        }

        /*
        |--------------------------------------------------------------------------
        | Daily Transaction Trend - Last 14 Days
        |--------------------------------------------------------------------------
        */

        $days = collect(range(13, 0))->map(fn($i) => now()->subDays($i))->values();
        $dailyLabels = $days->map(fn($date) => $date->format('M d'))->toArray();
        $dailyTransactionData = [];

        foreach ($days as $day) {
            $dailyTransactionData[] = $this->tableExists('stock_transactions')
                ? (int) tap(DB::table('stock_transactions'), fn($q) => $this->applyWarehouseScope($q))
                    ->whereDate('transacted_at', $day->format('Y-m-d'))
                    ->count()
                : 0;
        }

        /*
        |--------------------------------------------------------------------------
        | Transaction Type Distribution
        |--------------------------------------------------------------------------
        */

        $transactionTypeRows = $this->tableExists('stock_transactions')
            ? tap(
                DB::table('stock_transactions')
                    ->select('transaction_type', DB::raw('COUNT(*) as total'))
                    ->groupBy('transaction_type')
                    ->orderBy('transaction_type'),
                fn($q) => $this->applyWarehouseScope($q)
            )->get()
            : collect();

        $transactionTypeLabels = $transactionTypeRows
            ->pluck('transaction_type')
            ->map(fn($type) => ucwords(str_replace('_', ' ', $type)))
            ->toArray();

        $transactionTypeData = $transactionTypeRows
            ->pluck('total')
            ->map(fn($v) => (int) $v)
            ->toArray();

        /*
        |--------------------------------------------------------------------------
        | Stock by Warehouse
        |--------------------------------------------------------------------------
        */

        $stockByWarehouseRows = $this->hasTables(['warehouse_stocks', 'warehouses'])
            ? tap(
                DB::table('warehouse_stocks')
                    ->join('warehouses', 'warehouses.id', '=', 'warehouse_stocks.warehouse_id')
                    ->select('warehouses.name', DB::raw('SUM(warehouse_stocks.quantity) as total_stock'))
                    ->groupBy('warehouses.id', 'warehouses.name')
                    ->orderByDesc('total_stock')
                    ->limit(10),
                fn($q) => $this->applyWarehouseScope($q, 'warehouse_stocks.warehouse_id')
            )->get()
            : collect();

        $stockByWarehouseLabels = $stockByWarehouseRows->pluck('name')->toArray();
        $stockByWarehouseData = $stockByWarehouseRows->pluck('total_stock')->map(fn($v) => (int) $v)->toArray();

        /*
        |--------------------------------------------------------------------------
        | Stock Value by Warehouse
        |--------------------------------------------------------------------------
        */

        $stockValueRows = $this->hasTables(['warehouse_stocks', 'warehouses', 'supply_items'])
            ? tap(
                DB::table('warehouse_stocks')
                    ->join('warehouses', 'warehouses.id', '=', 'warehouse_stocks.warehouse_id')
                    ->join('supply_items', 'supply_items.id', '=', 'warehouse_stocks.supply_item_id')
                    ->select('warehouses.name', DB::raw('SUM(warehouse_stocks.quantity * COALESCE(supply_items.unit_cost, 0)) as total_value'))
                    ->groupBy('warehouses.id', 'warehouses.name')
                    ->orderByDesc('total_value')
                    ->limit(10),
                fn($q) => $this->applyWarehouseScope($q, 'warehouse_stocks.warehouse_id')
            )->get()
            : collect();

        $stockValueLabels = $stockValueRows->pluck('name')->toArray();
        $stockValueData = $stockValueRows->pluck('total_value')->map(fn($v) => round((float) $v, 2))->toArray();

        /*
        |--------------------------------------------------------------------------
        | Stock by Category
        |--------------------------------------------------------------------------
        */

        $categoryStockRows = $this->hasTables(['warehouse_stocks', 'supply_items', 'supply_categories'])
            ? tap(
                DB::table('warehouse_stocks')
                    ->join('supply_items', 'supply_items.id', '=', 'warehouse_stocks.supply_item_id')
                    ->leftJoin('supply_categories', 'supply_categories.id', '=', 'supply_items.category_id')
                    ->select(DB::raw("COALESCE(supply_categories.name, 'Uncategorized') as category_name"), DB::raw('SUM(warehouse_stocks.quantity) as total_stock'))
                    ->groupBy('category_name')
                    ->orderByDesc('total_stock'),
                fn($q) => $this->applyWarehouseScope($q, 'warehouse_stocks.warehouse_id')
            )->get()
            : collect();

        $categoryStockLabels = $categoryStockRows->pluck('category_name')->toArray();
        $categoryStockData = $categoryStockRows->pluck('total_stock')->map(fn($v) => (int) $v)->toArray();

        /*
        |--------------------------------------------------------------------------
        | Critical Stock Graph and Table
        |--------------------------------------------------------------------------
        */

        $criticalRows = $this->hasTables(['warehouse_stocks', 'supply_items', 'warehouses'])
            ? tap(
                DB::table('warehouse_stocks')
                    ->join('supply_items', 'supply_items.id', '=', 'warehouse_stocks.supply_item_id')
                    ->join('warehouses', 'warehouses.id', '=', 'warehouse_stocks.warehouse_id')
                    ->select(
                        'supply_items.item_code',
                        'supply_items.name as item_name',
                        'warehouses.name as warehouse_name',
                        'warehouse_stocks.quantity',
                        'supply_items.reorder_level',
                        DB::raw('(supply_items.reorder_level - warehouse_stocks.quantity) as shortage')
                    )
                    ->whereColumn('warehouse_stocks.quantity', '<', 'supply_items.reorder_level')
                    ->where('supply_items.reorder_level', '>', 0)
                    ->orderByDesc('shortage')
                    ->limit(10),
                fn($q) => $this->applyWarehouseScope($q, 'warehouse_stocks.warehouse_id')
            )->get()
            : collect();

        $criticalLabels = $criticalRows
            ->map(fn($row) => $row->item_name . ' - ' . $row->warehouse_name)
            ->toArray();

        $criticalCurrentData = $criticalRows->pluck('quantity')->map(fn($v) => (int) $v)->toArray();
        $criticalReorderData = $criticalRows->pluck('reorder_level')->map(fn($v) => (int) $v)->toArray();

        /*
        |--------------------------------------------------------------------------
        | Top Issued Items
        |--------------------------------------------------------------------------
        */

        $topIssuedRows = $this->hasTables(['stock_transactions', 'supply_items'])
            ? tap(
                DB::table('stock_transactions')
                    ->join('supply_items', 'supply_items.id', '=', 'stock_transactions.supply_item_id')
                    ->select('supply_items.name', DB::raw('ABS(SUM(stock_transactions.quantity)) as total_issued'))
                    ->where('stock_transactions.transaction_type', 'issuance')
                    ->where('stock_transactions.quantity', '<', 0)
                    ->groupBy('supply_items.id', 'supply_items.name')
                    ->orderByDesc('total_issued')
                    ->limit(10),
                fn($q) => $this->applyWarehouseScope($q, 'stock_transactions.warehouse_id')
            )->get()
            : collect();

        $topIssuedLabels = $topIssuedRows->pluck('name')->toArray();
        $topIssuedData = $topIssuedRows->pluck('total_issued')->map(fn($v) => (int) $v)->toArray();

        /*
        |--------------------------------------------------------------------------
        | Status Charts
        |--------------------------------------------------------------------------
        */

        [$issuanceStatusLabels, $issuanceStatusData] = $this->statusChart('stock_issuances', 'warehouse_id');
        [$adjustmentStatusLabels, $adjustmentStatusData] = $this->statusChart('stock_adjustments', 'warehouse_id');

        $transferStatusRows = $this->tableExists('warehouse_transfers')
            ? tap(
                DB::table('warehouse_transfers')
                    ->select('status', DB::raw('COUNT(*) as total'))
                    ->groupBy('status'),
                fn($q) => $this->applyTransferScope($q)
            )->get()
            : collect();

        $transferStatusLabels = $transferStatusRows->pluck('status')->map(fn($v) => ucfirst($v))->toArray();
        $transferStatusData = $transferStatusRows->pluck('total')->map(fn($v) => (int) $v)->toArray();

        /*
        |--------------------------------------------------------------------------
        | Return Condition
        |--------------------------------------------------------------------------
        */

        $returnConditionRows = $this->hasTables(['stock_return_items', 'stock_returns'])
            ? tap(
                DB::table('stock_return_items')
                    ->join('stock_returns', 'stock_returns.id', '=', 'stock_return_items.stock_return_id')
                    ->select('stock_return_items.condition', DB::raw('SUM(stock_return_items.quantity_returned) as total'))
                    ->groupBy('stock_return_items.condition'),
                fn($q) => $this->applyWarehouseScope($q, 'stock_returns.warehouse_id')
            )->get()
            : collect();

        $returnConditionLabels = $returnConditionRows->pluck('condition')->map(fn($v) => ucfirst($v))->toArray();
        $returnConditionData = $returnConditionRows->pluck('total')->map(fn($v) => (int) $v)->toArray();

        /*
        |--------------------------------------------------------------------------
        | Recent Transactions Table
        |--------------------------------------------------------------------------
        */

        $recentTransactions = $this->hasTables(['stock_transactions', 'warehouses', 'supply_items', 'users'])
            ? tap(
                DB::table('stock_transactions')
                    ->leftJoin('warehouses', 'warehouses.id', '=', 'stock_transactions.warehouse_id')
                    ->leftJoin('supply_items', 'supply_items.id', '=', 'stock_transactions.supply_item_id')
                    ->leftJoin('users', 'users.id', '=', 'stock_transactions.performed_by')
                    ->select(
                        'stock_transactions.transaction_type',
                        'stock_transactions.quantity',
                        'stock_transactions.balance_before',
                        'stock_transactions.balance_after',
                        'stock_transactions.transacted_at',
                        'warehouses.name as warehouse_name',
                        'supply_items.item_code',
                        'supply_items.name as item_name',
                        'users.name as performed_by_name'
                    )
                    ->orderByDesc('stock_transactions.transacted_at')
                    ->orderByDesc('stock_transactions.id')
                    ->limit(10),
                fn($q) => $this->applyWarehouseScope($q, 'stock_transactions.warehouse_id')
            )->get()
            : collect();

        /*
        |--------------------------------------------------------------------------
        | Pending Approval Tables
        |--------------------------------------------------------------------------
        */

        $pendingIssuanceRows = $this->hasTables(['stock_issuances', 'warehouses', 'users'])
            ? tap(
                DB::table('stock_issuances')
                    ->leftJoin('warehouses', 'warehouses.id', '=', 'stock_issuances.warehouse_id')
                    ->leftJoin('users', 'users.id', '=', 'stock_issuances.issued_by')
                    ->select(
                        'stock_issuances.issuance_no',
                        'stock_issuances.issued_to',
                        'stock_issuances.purpose',
                        'stock_issuances.created_at',
                        'warehouses.name as warehouse_name',
                        'users.name as requested_by_name'
                    )
                    ->where('stock_issuances.status', 'pending')
                    ->orderByDesc('stock_issuances.created_at')
                    ->limit(5),
                fn($q) => $this->applyWarehouseScope($q, 'stock_issuances.warehouse_id')
            )->get()
            : collect();

        $pendingTransferRows = $this->hasTables(['warehouse_transfers', 'warehouses', 'users'])
            ? tap(
                DB::table('warehouse_transfers')
                    ->leftJoin('warehouses as from_warehouses', 'from_warehouses.id', '=', 'warehouse_transfers.from_warehouse_id')
                    ->leftJoin('warehouses as to_warehouses', 'to_warehouses.id', '=', 'warehouse_transfers.to_warehouse_id')
                    ->leftJoin('users', 'users.id', '=', 'warehouse_transfers.requested_by')
                    ->select(
                        'warehouse_transfers.transfer_no',
                        'warehouse_transfers.created_at',
                        'from_warehouses.name as from_warehouse_name',
                        'to_warehouses.name as to_warehouse_name',
                        'users.name as requested_by_name'
                    )
                    ->where('warehouse_transfers.status', 'pending')
                    ->orderByDesc('warehouse_transfers.created_at')
                    ->limit(5),
                fn($q) => $this->applyTransferScope($q)
            )->get()
            : collect();

        $pendingAdjustmentRows = $this->hasTables(['stock_adjustments', 'warehouses', 'supply_items', 'users'])
            ? tap(
                DB::table('stock_adjustments')
                    ->leftJoin('warehouses', 'warehouses.id', '=', 'stock_adjustments.warehouse_id')
                    ->leftJoin('supply_items', 'supply_items.id', '=', 'stock_adjustments.supply_item_id')
                    ->leftJoin('users', 'users.id', '=', 'stock_adjustments.requested_by')
                    ->select(
                        'stock_adjustments.adjustment_no',
                        'stock_adjustments.type',
                        'stock_adjustments.quantity',
                        'stock_adjustments.reason',
                        'stock_adjustments.created_at',
                        'warehouses.name as warehouse_name',
                        'supply_items.name as item_name',
                        'users.name as requested_by_name'
                    )
                    ->where('stock_adjustments.status', 'pending')
                    ->orderByDesc('stock_adjustments.created_at')
                    ->limit(5),
                fn($q) => $this->applyWarehouseScope($q, 'stock_adjustments.warehouse_id')
            )->get()
            : collect();

        return view('supplies.analytics.dashboard', compact(
            'canViewAnalytics',
            'totalWarehouses',
            'activeWarehouses',
            'totalSupplyItems',
            'activeSupplyItems',
            'totalStockQuantity',
            'totalStockValue',
            'zeroStockCount',
            'criticalStockCount',
            'totalTransactions',
            'stockInQty',
            'stockOutQty',
            'pendingIssuancesCount',
            'pendingTransfersCount',
            'pendingAdjustmentsCount',

            'movementLabels',
            'movementIn',
            'movementOut',
            'movementNet',

            'dailyLabels',
            'dailyTransactionData',

            'transactionTypeLabels',
            'transactionTypeData',

            'stockByWarehouseLabels',
            'stockByWarehouseData',

            'stockValueLabels',
            'stockValueData',

            'categoryStockLabels',
            'categoryStockData',

            'criticalRows',
            'criticalLabels',
            'criticalCurrentData',
            'criticalReorderData',

            'topIssuedLabels',
            'topIssuedData',

            'issuanceStatusLabels',
            'issuanceStatusData',

            'transferStatusLabels',
            'transferStatusData',

            'adjustmentStatusLabels',
            'adjustmentStatusData',

            'returnConditionLabels',
            'returnConditionData',

            'recentTransactions',
            'pendingIssuanceRows',
            'pendingTransferRows',
            'pendingAdjustmentRows'
        ));
    }

    private function tableExists(string $table): bool
    {
        return Schema::hasTable($table);
    }

    private function hasTables(array $tables): bool
    {
        foreach ($tables as $table) {
            if (! Schema::hasTable($table)) {
                return false;
            }
        }

        return true;
    }

    private function applyWarehouseScope(Builder $query, string $column = 'warehouse_id'): Builder
    {
        $user = auth()->user();

        if ($user?->can('analytics.view_any')) {
            return $query;
        }

        if ($user?->warehouse_id) {
            return $query->where($column, $user->warehouse_id);
        }

        return $query->whereRaw('1 = 0');
    }

    private function applyTransferScope(Builder $query): Builder
    {
        $user = auth()->user();

        if ($user?->can('analytics.view_any')) {
            return $query;
        }

        if ($user?->warehouse_id) {
            return $query->where(function ($q) use ($user) {
                $q->where('warehouse_transfers.from_warehouse_id', $user->warehouse_id)
                    ->orWhere('warehouse_transfers.to_warehouse_id', $user->warehouse_id);
            });
        }

        return $query->whereRaw('1 = 0');
    }

    private function statusChart(string $table, string $warehouseColumn): array
    {
        if (! $this->tableExists($table)) {
            return [[], []];
        }

        $rows = tap(
            DB::table($table)
                ->select('status', DB::raw('COUNT(*) as total'))
                ->groupBy('status'),
            fn($q) => $this->applyWarehouseScope($q, $warehouseColumn)
        )->get();

        return [
            $rows->pluck('status')->map(fn($v) => ucfirst($v))->toArray(),
            $rows->pluck('total')->map(fn($v) => (int) $v)->toArray(),
        ];
    }
}
