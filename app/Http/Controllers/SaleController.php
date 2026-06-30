<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        // 1. Get data from your 'sales' table
        $sales = DB::table('sales')->get();

        // 2. Return the view file (resources/views/sales.blade.php)
        return view('sales', compact('sales'));
    }
}