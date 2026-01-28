<?php

use App\Http\Controllers\personas_module\PermisosController;
use Illuminate\Support\Facades\Route;

Route::prefix('permisos')->group(function () {
        //POST Routes
        Route::post('/', [PermisosController::class, 'create']);
        Route::post('/activate', [PermisosController::class, 'activate']);


        //PATCH Routes
        Route::patch('/{id}', [PermisosController::class, 'update']);


        //DELETE Routes
        Route::delete('/{id}', [PermisosController::class, 'desactivate']);


        //GET Routes
        Route::get('/all', [PermisosController::class, 'getAllPermisos']);
        Route::get('/{id}', [PermisosController::class, 'getById']);
    });