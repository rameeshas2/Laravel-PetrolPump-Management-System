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
    Schema::create('expenses', function (Blueprint $table) {
        $table->string('Expense_id')->primary(); 
        $table->string('Expense_Type');
        $table->date('Expense_Date'); // <--- Ensure this is exactly like this
        $table->decimal('Amount', 15, 2);
        $table->string('Employee_id')->nullable();
        $table->string('Supplier_id')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
