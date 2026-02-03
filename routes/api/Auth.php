<?php

use App\Http\Controllers\personas_module\AuthController;
use App\Http\Controllers\personas_module\UserController;
use App\Http\Controllers\productos_module\LotesController;
use Illuminate\Support\Facades\Route;

 Route::prefix('auth')
        ->middleware([
            'jwt.cookie',
            'jwt.auth',
            'isAdmin',
            'RegistrarActividad:GET,POST,PATCH,DELETE',
            'CSP'
        ])
        ->group(function () {


         




            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('me', [AuthController::class, 'me']);
        });