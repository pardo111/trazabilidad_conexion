<?php

use App\Http\Controllers\personas_module\TelefonosPersonaController;
use Illuminate\Support\Facades\Route;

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