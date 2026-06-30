<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Fuel;

class TransactionController extends Controller
{
public function index() {
    $employees = Employee::all();
    $transactions = Transaction::all();
    $customers = Customer::all();
    $fuels = Fuel::all();
    return view('transactions', compact('employees', 'transactions', 'customers', 'fuels')); // Points to transactions.blade.php
}

    public function store(Request $request) {
        Transaction::create($request->all());
        return redirect()->route('transactions.index')->with('success', 'Transaction added!');
    }

    public function update(Request $request, $id) {
        $transaction = Transaction::findOrFail($id);
        $transaction->update($request->all());
        return redirect()->route('transactions.index')->with('success', 'Transaction updated!');
    }

    public function destroy($id) {
        Transaction::findOrFail($id)->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted!');
    }
}