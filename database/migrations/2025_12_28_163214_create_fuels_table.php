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
        Schema::create('fuels', function (Blueprint $table) {
    $table->string('Fuel_id')->primary();
    $table->string('Fuel_Type');
    $table->decimal('Price_per_Liter', 10, 2);
    $table->integer('Stock_Available');
    $table->string('Supplier_id');
    $table->string('Transaction_id');
    $table->string('Vehicle_id');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuels');
    }
};
