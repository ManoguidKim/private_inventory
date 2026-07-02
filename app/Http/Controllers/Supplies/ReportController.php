<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function stockCard()
    {
        return view('supplies.report.stock-card.index');
    }
}
