<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\DashboardController;

// Route::get('/', function () {
//     return view('layouts.app');
// });

Route::resource('dashboard', DashboardController::class)
    ->only(['index']);

Route::redirect('/', '/dashboard');
