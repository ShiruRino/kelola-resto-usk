<?php

use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Transaction;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TableController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('login');
});
Route::get('/login', function () {
    return view('login');
})->name('login.index');
Route::get('/dashboard', function () {
    $customerCount = Customer::count();
    $productCount = Product::count();
    $orderCount = Order::count();
    $transactionCount = Transaction::count();
    return view('dashboard', compact('customerCount', 'productCount', 'orderCount', 'transactionCount'));
})->name('dashboard');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::resource('customers', CustomerController::class);
Route::resource('products', ProductController::class);
Route::resource('tables', TableController::class);
Route::resource('orders', OrderController::class);
Route::resource('transactions', TransactionController::class);
Route::post('/transactions-print-all', [TransactionController::class, 'printAll'])->name('transactions.printAll');
Route::get('/transactions-generate-receipt/{transaction}', [TransactionController::class, 'generateReceipt'])->name('transactions.generateReceipt');