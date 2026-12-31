<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lab9Controller;

// If this is an existing project, keep all old routes and add these two.
Route::get('/lab9', [Lab9Controller::class, 'index'])->name('lab9.index');
Route::post('/lab9/submit', [Lab9Controller::class, 'submit'])->name('lab9.submit');
