<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        return view('supplies.transaction.adjustment.index');
    }
}
