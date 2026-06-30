<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    // Laravel now automatically finds the 'employees' table
    protected $table = 'employees'; 

    protected $primaryKey = 'Employee_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'Employee_id', 
        'Name', 
        'Role', 
        'Shift_Time', 
        'Salary', 
        'Transaction_id', 
        'Expense_id'
    ];
}