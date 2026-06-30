<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    // Table Name
    protected $table = 'customers';

    // Primary Key (Since it's not "id")
    protected $primaryKey = 'Customer_id';

    // Disable auto-incrementing since IDs are manual strings
    public $incrementing = false;

    // Type of primary key
    protected $keyType = 'string';

    // Disable timestamps if your table doesn't have created_at/updated_at
    public $timestamps = false;

    // Mass assignable fields
    protected $fillable = [
        'Customer_id',
        'Customer_name',
        'Vehicle_number',
        'contact',
        'Transaction_id'
    ];
}