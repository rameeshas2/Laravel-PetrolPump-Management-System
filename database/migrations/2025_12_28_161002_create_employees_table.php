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
    Schema::create('employees', function (Blueprint $table) {
        $table->string('Employee_id')->primary(); // Using string ID like E000001
        $table->string('Name');
        $table->string('Role');
        $table->string('Shift_Time');
        $table->decimal('Salary', 10, 2);
        $table->string('Transaction_id')->nullable();
        $table->string('Expense_id')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
