<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $primaryKey = 'Expense_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Expense_id', 
        'Expense_Type', 
        'Expense_Date', 
        'Amount', 
        'Employee_id', 
        'Supplier_id'
    ];
}