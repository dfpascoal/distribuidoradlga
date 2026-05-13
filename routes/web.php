<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('suppliers', SupplierController::class)->except(['show']);
    Route::resource('schools',   SchoolController::class)->except(['show']);
    Route::resource('products',  ProductController::class)->except(['show']);
    Route::resource('orders',    OrderController::class);
    Route::get('orders/{order}/receipt', [OrderController::class, 'receipt'])->name('orders.receipt');

    Route::get('distributor',       [DistributorController::class, 'index'])->name('distributor.index');
    Route::get('distributor/edit',  [DistributorController::class, 'edit'])->name('distributor.edit');
    Route::put('distributor',       [DistributorController::class, 'update'])->name('distributor.update');
});

require __DIR__.'/auth.php';
