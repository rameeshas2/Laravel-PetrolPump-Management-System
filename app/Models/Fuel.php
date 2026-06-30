<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fuel extends Model
{
    protected $primaryKey = 'Fuel_id';
    public $incrementing = false; // since IDs are strings
    protected $keyType = 'string';
    
    protected $fillable = [
        'Fuel_id', 'Fuel_Type', 'Price_per_Liter', 'Stock_Available',
        'Supplier_id', 'Transaction_id', 'Vehicle_id'
    ];

    // Define relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'Supplier_id', 'Supplier_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'Transaction_id', 'Transaction_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'Vehicle_id', 'Vehicle_id');
    }
}
