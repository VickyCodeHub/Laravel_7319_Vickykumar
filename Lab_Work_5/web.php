
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Display Product Form
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');

// Store Product in Database
Route::post('/products/store', [ProductController::class, 'store'])
    ->name('products.store');

