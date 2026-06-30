<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\FuelController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VehicleController;

// Single route for the home page
Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/update-price', [DashboardController::class, 'updatePrice'])->name('price.update');



Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
Route::put('/customers/{id}', [CustomerController::class, 'update'])->name('customers.update');
// Rename this to .destroy or ensure it matches your blade
Route::delete('/customers/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');


Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
Route::post('/employees/update', [EmployeeController::class, 'update'])->name('employees.update');
Route::get('/employees/delete/{id}', [EmployeeController::class, 'destroy'])->name('employees.delete');



Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/expenses/store', [ExpenseController::class, 'store'])->name('expenses.store');
Route::post('/expenses/update', [ExpenseController::class, 'update'])->name('expenses.update');
Route::get('/expenses/delete/{id}', [ExpenseController::class, 'destroy'])->name('expenses.delete');


Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendPassword'])->name('password.email');


Route::get('/api/fuel-stock', [FuelController::class, 'getStockData'])->name('api.fuel.stock');


Route::get('/fuel', [FuelController::class, 'index'])->name('fuel.index');
Route::post('/fuel', [FuelController::class, 'store'])->name('fuel.store');
Route::put('/fuel/{id}', [FuelController::class, 'update'])->name('fuel.update');
Route::delete('/fuel/{id}', [FuelController::class, 'destroy'])->name('fuel.destroy');


Route::get('/inventory', [FuelController::class, 'index'])->name('inventory.index');
Route::post('/inventory/order', [FuelController::class, 'storeOrder'])->name('inventory.order');


// Login Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);

// Logout Route
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');


Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});


Route::get('/sales-page', [SaleController::class, 'index']);
Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');


Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');


Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
Route::put('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
Route::delete('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');



Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::put('/transactions/{id}', [TransactionController::class, 'update'])->name('transactions.update');
Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])->name('transactions.destroy');



Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
Route::put('/vehicles/{id}', [VehicleController::class, 'update'])->name('vehicles.update');
Route::delete('/vehicles/{id}', [VehicleController::class, 'destroy'])->name('vehicles.destroy');