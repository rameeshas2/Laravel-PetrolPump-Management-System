<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    // Tell Laravel the actual table name
    protected $table = 'sales';

    // Tell Laravel the actual primary key name
    protected $primaryKey = 'sale_id';

    protected $fillable = ['sale_id', 'Customer_id', 'fuel_type', 'liters', 'price_per_liter', 'total_amount', 'sale_date'];
}