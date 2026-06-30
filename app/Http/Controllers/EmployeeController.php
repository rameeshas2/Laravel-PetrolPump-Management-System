<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Transaction;
use App\Models\Expense;

class EmployeeController extends Controller
{
    public function index() {
        // Fetches data from your 'employee' table
        $employees = Employee::all();
        $transactions = Transaction::all();
        $expenses = Expense::all();
        return view('employee', compact('employees', 'transactions', 'expenses'));
    }

    public function store(Request $request) {
        Employee::create($request->all());
        return redirect()->back()->with('success', 'Employee added successfully!');
    }

    public function update(Request $request) {
        // Use the Employee_id primary key from your database
        $employee = Employee::findOrFail($request->edit_Employee_id);
        $employee->update([
            'Name'       => $request->edit_Name,
            'Role'       => $request->edit_Role,
            'Shift_Time' => $request->edit_Shift_Time,
            'Salary'     => $request->edit_Salary,
        ]);
        return redirect()->back()->with('success', 'Employee updated!');
    }

    public function destroy($id) {
        Employee::where('Employee_id', $id)->delete();
        return redirect()->back()->with('success', 'Employee removed!');
    }
}