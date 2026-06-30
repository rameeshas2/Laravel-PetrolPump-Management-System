<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Expense;
use App\Models\Fuel;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index() {
    $suppliers = Supplier::all();
    // $transactions = Transaction::all();
    $expenses = Expense::all();
    $fuels = Fuel::all();

    return view('supplier', compact('suppliers', 'expenses', 'fuels'));
// Points to supplier.blade.php
}

    public function store(Request $request) {
        Supplier::create($request->all());
        return redirect()->back()->with('success', 'Supplier added successfully!');
    }

    public function update(Request $request, $id) {
        $supplier = Supplier::findOrFail($id);
        $supplier->update($request->all());
        return redirect()->back()->with('success', 'Supplier updated successfully!');
    }

    public function destroy($id) {
        Supplier::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Supplier deleted!');
    }
}