<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Customer;
use App\Models\Fuel;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index() {
        $vehicles = Vehicle::all();
        $customers = Customer::all();
        $fuels = Fuel::all();
        return view('vehicles', compact('vehicles', 'customers', 'fuels'));
    }

    public function store(Request $request) {
        Vehicle::create($request->all());
        return redirect()->route('vehicles.index')->with('success', 'Vehicle added successfully!');
    }

    public function update(Request $request, $id) {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->update($request->all());
        return redirect()->route('vehicles.index')->with('success', 'Vehicle updated successfully!');
    }

    public function destroy($id) {
        Vehicle::findOrFail($id)->delete();
        return redirect()->route('vehicles.index')->with('success', 'Vehicle deleted!');
    }
}