<?php

use App\Http\Controllers\personas_module\UserController;
use Illuminate\Support\Facades\Route;

 Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'getUserPage']);
        Route::get('/{id}', [UserController::class, 'getById']);
        Route::post('/', [UserController::class, 'create']);
        Route::patch('/{id}', [UserController::class, 'update']);
        Route::get('/search/email/{email}', [UserController::class, 'getLikeEmail']);
        Route::get('/search/dui/{dui}', [UserController::class, 'getLikeDui']);
        Route::get('/search/nombre/{nombre}', [UserController::class, 'getLikeNombre']);
        Route::get('/search/apellido/{apellido}', [UserController::class, 'getLikeApellido']);
        Route::get('/search/municipio/{municipio}', [UserController::class, 'getLikeMunicipio']);
    
            Route::post('/foto-perfil', [UserController::class, 'guardarFotoPerfil']);
            Route::get('/foto-perfil/{id_user}', [UserController::class, 'obtenerFotoPerfil']);

        });