
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageUploadController;

Route::get('/', [ImageUploadController::class, 'index'])
    ->name('uploads.index');

Route::post('/upload', [ImageUploadController::class, 'store'])
    ->name('uploads.store');
