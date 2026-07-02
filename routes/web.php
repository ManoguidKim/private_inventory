<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\Supplies\ItemController;
use App\Http\Controllers\Supplies\ReportController;
use App\Http\Controllers\Supplies\StockAdjustmentController;
use App\Http\Controllers\Supplies\StockIssuanceController;
use App\Http\Controllers\Supplies\StockReturnController;
use App\Http\Controllers\Supplies\SupplierController;
use App\Http\Controllers\Supplies\SupplyAnalyticsController;
use App\Http\Controllers\Supplies\SupplyCategoryController;
use App\Http\Controllers\Supplies\WarehouseController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('login');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {


    // Supplies Routes


    // Report
    Route::get('supplies/report/stock-card', [ReportController::class, 'stockCard'])->name('report.stock-card');
    // Warehouse
    Route::get('supplies/warehouse', [WarehouseController::class, 'index'])->name('warehouse.index')->can('warehouse.view');
    Route::get('supplies/warehouse/stock', [WarehouseController::class, 'stock'])->name('warehouse.stock');
    Route::get('supplies/warehouse/critical-stock', [WarehouseController::class, 'criticalStock'])->name('warehouse.critical-stock');
    Route::get('supplies/warehouse/supply-item/transfer', [WarehouseController::class, 'warehouseTransfer'])->name('warehouse.supply.item.transfer');
    // Transaction Issuance
    Route::get('supplies/transaction/issuance', [StockIssuanceController::class, 'index'])->name('transaction.issuance.index');
    // Transaction Return
    Route::get('supplies/transaction/return', [StockReturnController::class, 'index'])->name('transaction.return.index');
    // Transaction Adjustment
    Route::get('supplies/transaction/adjustment', [StockAdjustmentController::class, 'index'])->name('transaction.adjustment.index');
    // Transaction Transfer

    // Supply Category
    Route::get('supplies/categories', [SupplyCategoryController::class, 'index'])->name('supply-categories.index');
    // Supplier
    Route::get('supplies/suppliers', [SupplierController::class, 'index'])->name('suppliers.index')->can('supplier.view');
    // Supply Item
    Route::get('supplies/items', [ItemController::class, 'index'])->name('supply-items.index');
    // Role
    Route::get('role', [RoleController::class, 'index'])->name('role.index')->can('role.manage');
    // User
    Route::get('user', [UserController::class, 'index'])->name('user.index')->can('user.view');

    route::get('/dashboard', [SupplyAnalyticsController::class, 'index'])->name('dashboard');
});
