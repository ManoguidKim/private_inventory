<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StockIssuanceController extends Controller
{
    public function index()
    {
        return view('supplies.transaction.issuance.index');
    }
}
