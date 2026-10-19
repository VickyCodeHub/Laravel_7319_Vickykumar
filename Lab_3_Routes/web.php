
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Welcome to Home Page';
});

Route::get('/about', function () {
    return 'Welcome to About Page';
});

Route::get('/contact', function () {
    return 'Welcome to Contact Page';
});

// Wildcard route using name
Route::get('/user/{name}', function ($name) {
    return 'Welcome, ' . $name;
});

// Wildcard route using ID
Route::get('/student/{id}', function ($id) {
    return 'Student ID: ' . $id;
});

// Wildcard route to change page content
Route::get('/page/{content}', function ($content) {
    return 'Page Content: ' . $content;
});
