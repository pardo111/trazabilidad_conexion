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


            Route::post('/foto', [LotesController::class, 'uploadPhoto']);
            Route::get('/foto/{id_lote}', [LotesController::class, 'getPhoto']);


            Route::post('/foto-perfil', [UserController::class, 'guardarFotoPerfil']);
            Route::get('/foto-perfil/{id_user}', [UserController::class, 'obtenerFotoPerfil']);




            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('me', [AuthController::class, 'me']);
        });