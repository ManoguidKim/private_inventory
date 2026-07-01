<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SupplyCategoryController extends Controller
{
    public function index()
    {
        return view('supplies.category.index');
    }
}
