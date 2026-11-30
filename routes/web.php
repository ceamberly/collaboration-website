<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchantController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('merchants', MerchantController::class);