<?php

use App\Http\Controllers\personas_module\PersonasController;
use Illuminate\Support\Facades\Route;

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