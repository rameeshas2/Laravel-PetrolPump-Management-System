<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fuel; // Changed from FuelStock to Fuel to match your methods
use App\Models\Supplier; 
use App\Models\Transaction; 
use App\Models\Vehicle; 

class FuelController extends Controller
{
    public function index() {
        $fuels = Fuel::with(['supplier', 'transaction', 'vehicle'])->get();
        // Updated view path to inventory.index to match your sidebar
        // return view('inventory.index', compact('fuels')); 

         $suppliers = Supplier::all();
        $transactions = Transaction::all();
        $vehicles = Vehicle::all();
        return view('fuel', compact('fuels', 'suppliers', 'transactions', 'vehicles'));

}

    public function store(Request $request) {
        Fuel::create($request->all());
        return redirect()->back()->with('success', 'Fuel order placed successfully!');
    }

    public function update(Request $request, $id) {
        $fuel = Fuel::findOrFail($id);
        $fuel->update($request->all());
        return redirect()->back()->with('success', 'Stock updated successfully!');
    }

    public function destroy($id) {
        Fuel::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Record deleted!');
    }
    
    public function getStockData()
    {
        $stocks = Fuel::all();

        // Mapping database records to the chart/dashboard format
        $formattedStocks = [
            'petrol'    => $stocks->where('Fuel_Type', 'Petroli')->first()->Stock_Available ?? 0,
            'diesel'    => $stocks->where('Fuel_Type', 'Diesel')->first()->Stock_Available ?? 0,
            'hi-octane' => $stocks->where('Fuel_Type', 'Hi-octane')->first()->Stock_Available ?? 0,
        ];

        return response()->json($formattedStocks);
    }
}