<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    public function index()
    {
        return view('supplies.warehouse.index');
    }

    public function stock()
    {
        return view('supplies.warehouse.stock');
    }

    public function criticalStock()
    {
        return view('supplies.warehouse.critical-stock');
    }

    public function warehouseTransfer()
    {
        return view('supplies.transaction.warehouse-transfer.index');
    }
}
