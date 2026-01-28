<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Otp;
use Illuminate\Support\Facades\Route;

  Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect']);
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

    Route::prefix('/reset-password')->group(function () {
        Route::post('/reset', [Otp::class, 'resetWithOtp']);
        Route::post('/get-code', [Otp::class, 'sendOtp']);
    });