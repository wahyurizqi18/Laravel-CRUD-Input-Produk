<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// route dengan resource
Route::resource('/products', ProductController::class);

Route::get('/', function () {
    return view('welcome');
});
