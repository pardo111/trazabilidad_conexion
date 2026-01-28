<?php

use App\Http\Controllers\personas_module\CorreoPersonaController;
use Illuminate\Support\Facades\Route;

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