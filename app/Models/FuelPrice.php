<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FuelPrice extends Model
{
    use HasFactory;

    // This tells Laravel which table to use
    protected $table = 'fuel_prices';

    // This allows these columns to be updated via forms
    protected $fillable = [
        'fuel_type',
        'price_per_liter',
        'stock_quantity'
    ];
}