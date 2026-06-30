<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('customers', function (Blueprint $table) {
        // Use string for Customer_id since your data uses "C01", "C02", etc.
        $table->string('Customer_id')->primary(); 
        $table->string('Customer_name');
        $table->string('Vehicle_number');
        $table->string('contact');
        $table->string('Transaction_id')->nullable();
        // timestamps() is optional; remove if you don't want created_at/updated_at
        $table->timestamps(); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
