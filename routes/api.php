<?php

use App\Http\Controllers\personas_module\PersonasController;
use App\Http\Controllers\personas_module\TelefonosPersonaController;
use App\Http\Controllers\personas_module\CorreoPersonaController;
use App\Http\Controllers\personas_module\PermisosController;
use Illuminate\Support\Facades\Route;



Route::prefix('v1')->group(function () {

    Route::prefix('personas')->group(function () {

        //POST Routes
        Route::post('/', [PersonasController::class, 'create']);
        Route::post('/activate', [PersonasController::class, 'activate']);
        Route::post('/fully', [PersonasController::class, 'createFully']);

        //GET Routes
        Route::get('/all', [PersonasController::class, 'getAllPersonas']);
        Route::get('/{id}', [PersonasController::class, 'getPersonaById']);

        //PUT/PATCH/DELETE Routes
        Route::patch('/{id}', [PersonasController::class, 'update']);
        Route::delete('/{id}', [PersonasController::class, 'desactivate']);
    });




    Route::prefix('telefonos_persona')->group(function () {
        //POST Routes
        Route::post('/', [TelefonosPersonaController::class, 'create']);

        //DELETE Routes
        Route::delete('/{id}', [TelefonosPersonaController::class, 'delete']);

        //PUT/PATCH Routes
        Route::patch('/{id}', [TelefonosPersonaController::class, 'update']);

        //GET Routes
        Route::get('/{id}', [TelefonosPersonaController::class, 'findById']);
        Route::get('/exacto/{telefono}', [TelefonosPersonaController::class, 'getPersonaByTelefono']);
        Route::get('/parcial/{telefono}', [TelefonosPersonaController::class, 'getPersonaByTelefonoLike']);
    });



    Route::prefix('correos_persona')->group(function () {
        //POST Routes
        Route::post('/', [CorreoPersonaController::class, 'create']);
        Route::post('/activate', [CorreoPersonaController::class, 'activate']);

        //DELETE Routes
        Route::delete('/{id}', [CorreoPersonaController::class, 'desactivate']);

        //PUT/PATCH Routes
        Route::patch('/{id}', [CorreoPersonaController::class, 'update']);

        //GET Routes
        Route::get('/exacto/{email}', [CorreoPersonaController::class, 'findByEmail']);
        Route::get('/parcial/{email}', [CorreoPersonaController::class, 'findByEmailLike']);
    });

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
});









































/*autor: Ricardo Presentacion
*/
