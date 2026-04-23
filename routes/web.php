<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormController;

Route::get('/home', [HomeController::class, 'dashboard']);//menjalankan fungsi yang bernama dashboard

Route::get('/register', [FormController::class, 'register']);

Route::post('/register', [FormController::class, 'kirim']);