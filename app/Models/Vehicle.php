<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $table = 'vehicle';
    protected $primaryKey = 'Vehicle_id';
    public $incrementing = false; 
    protected $keyType = 'string';

    protected $fillable = [
        'Vehicle_id',
        'Vehicle_no',
        'Customer_id',
        'Company',
        'Vehicle_Type',
        'Fuel_id'
    ];

    public $timestamps = false;
}