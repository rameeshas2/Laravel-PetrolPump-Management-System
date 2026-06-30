<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'supplier'; // Matches your phpMyAdmin screenshot
    protected $primaryKey = 'Supplier_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['Supplier_id', 'Supplier_name', 'Contact_No', 'Expense_id', 'Fuel_id'];
}