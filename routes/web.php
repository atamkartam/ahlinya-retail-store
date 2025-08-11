<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('transactions.create');
});

// Routes untuk Produk
Route::resource('products', ProductController::class);

// Routes untuk Pelanggan
Route::resource('customers', CustomerController::class)->only(['index', 'create', 'store']);

// Routes untuk Transaksi
Route::get('transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::get('transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])->name('transactions.receipt');

// Routes untuk Laporan
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');