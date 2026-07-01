<?php

namespace App\Http\Controllers\Supplies;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        return view('supplies.item.index');
    }

    public function create()
    {
        return view('supplies.item.create');
    }
}
