<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\Lab8ProductController;
// Add this route to your existing routes/web.php; do not delete existing routes.
Route::get('/lab8/products', [Lab8ProductController::class, 'index'])->name('lab8.products.index');
