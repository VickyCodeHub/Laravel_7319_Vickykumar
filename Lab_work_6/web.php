<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Lab Work 6 - Product API Routes
|--------------------------------------------------------------------------
| If your project already has routes in this file, keep them and add only
| these three routes. Do not delete your existing project routes.
*/

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');
