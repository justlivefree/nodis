<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::middleware('guest')->post('login', [AuthController::class, 'login']);
    Route::middleware('guest')->post('register', [AuthController::class, 'register']);
    Route::middleware('guest')->post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::middleware('auth')->post('logout', [AuthController::class, 'logout']);
});

