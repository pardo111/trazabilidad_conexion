<?php

use App\Http\Controllers\productos_module\TratamientosController;
use Illuminate\Support\Facades\Route;

   Route::prefix('/tratamientos')->group(function () {
        Route::post('/', [TratamientosController::class, 'create']);
        Route::get('/', [TratamientosController::class, 'getAll']);
        Route::get('/{id}', [TratamientosController::class, 'getById']);
        Route::patch('/{id}', [TratamientosController::class, 'update']);
        Route::delete('/{id}', [TratamientosController::class, 'delete']);
    });