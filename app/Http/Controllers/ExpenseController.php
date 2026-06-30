<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Supplier;
use App\Models\Employee;
use App\Models\Transaction;

class ExpenseController extends Controller
{
    public function index() {
        $expenses = Expense::orderBy('Expense_Date', 'DESC')->get();
        $employees = Employee::all();
        $suppliers = Supplier::all();
        $transactions = Transaction::all(); // if needed for other dropdowns

        return view('expense', compact('expenses', 'employees','suppliers','transactions'));

    }

    public function store(Request $request) {
        Expense::create($request->all());
        return redirect()->back()->with('success', 'Expense added successfully!');
    }

    public function update(Request $request) {
        $expense = Expense::findOrFail($request->edit_Expense_id);
        $expense->update([
            'Expense_Type' => $request->edit_Expense_type,
            'Expense_Date' => $request->edit_Expense_date,
            'Amount'       => $request->edit_Amount,
            'Employee_id'  => $request->edit_Employee_id,
            'Supplier_id'  => $request->edit_Supplier_id,
        ]);
        return redirect()->back()->with('success', 'Expense updated!');
    }

    public function destroy($id) {
        Expense::where('Expense_id', $id)->delete();
        return redirect()->back()->with('success', 'Expense deleted!');
    }
}