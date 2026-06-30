<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;
use App\Models\Transaction;

class CustomerController extends Controller
{
    public function index() {
    // Fetch from 'customers' table and assign to $customers
    $customers = Customer::all();
    $transactions = Transaction::all(); // Fetch all transaction IDs
    
    $customers = DB::table('customers')->get();
    
    // Pass it to the view
    // return view('customer', compact('customers'));
    return view('customer', compact('customers', 'transactions'));
}

    public function store(Request $request) {
        DB::table('customers')->insert([
            'Customer_id' => $request->Customer_id,
            'Customer_name' => $request->Customer_name,
            'Vehicle_number' => $request->Vehicle_number,
            'contact' => $request->contact,
            'Transaction_id' => $request->Transaction_id
        ]);
        return redirect()->back()->with('success', 'Customer Added!');
    }

    public function update(Request $request) {
        // FIX: Changed 'customer' to 'customers'
        DB::table('customers')
            ->where('Customer_id', $request->edit_Customer_id)
            ->update([
                'Customer_name' => $request->edit_Customer_name,
                'Vehicle_number' => $request->edit_Vehicle_number,
                'contact' => $request->edit_contact
            ]);
        return redirect()->back()->with('success', 'Customer Updated!');
    }

    public function destroy($id) {
        // FIX: Changed 'customer' to 'customers'
        DB::table('customers')->where('Customer_id', $id)->delete();
        return redirect()->back()->with('success', 'Customer Deleted!');
    }
}