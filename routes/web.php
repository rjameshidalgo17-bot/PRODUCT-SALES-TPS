<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesController;
// routes/web.php
Route::resource('products', ProductController::class);
Route::resource('sales', SalesController::class);
Route::get('/products/{products}', [ProductController::class, 'show'])->name('products.view');
Route::get('/sales/{sales}', [SalesController::class, 'show'])->name('sales.view');