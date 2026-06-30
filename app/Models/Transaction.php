<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'Transaction_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'Transaction_id', 'Customer_id', 'Fuel_id', 
        'Quantities_per_Liter', 'Total_Amount', 
        'Payment_Method', 'Transaction_Date', 'Employee_id'
    ];
}