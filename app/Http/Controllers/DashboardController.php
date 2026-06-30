<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FuelPrice;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        // Get all fuel records
        $allFuel = FuelPrice::all();

        // Map them into an array. We use 'hi-octane' to match your Blade loop.
        $prices = [
            'petrol'    => $allFuel->where('fuel_type', 'petrol')->first()->price_per_liter ?? 0,
            'diesel'    => $allFuel->where('fuel_type', 'diesel')->first()->price_per_liter ?? 0,
            'hi-octane' => $allFuel->where('fuel_type', 'hi-octane')->first()->price_per_liter ?? 0,
        ];

        // Ensure stock keys match the Javascript in your Blade file
        $stockLevels = [
            'petrol'   => $allFuel->where('fuel_type', 'petrol')->first()->stock_quantity ?? 0,
            'diesel'   => $allFuel->where('fuel_type', 'diesel')->first()->stock_quantity ?? 0,
            'hiOctane' => $allFuel->where('fuel_type', 'hi-octane')->first()->stock_quantity ?? 0,
        ];

        $total_sales = Sale::count();

        return view('index', compact('prices', 'total_sales', 'stockLevels'));
    }

    public function updatePrice(Request $request)
    {
        $request->validate([
            'fuel_type' => 'required',
            'new_price' => 'required|numeric|min:0'
        ]);

        // Update the database
        FuelPrice::where('fuel_type', $request->fuel_type)
                 ->update(['price_per_liter' => $request->new_price]);

        return back()->with('success', 'Price updated successfully!');
    }
}