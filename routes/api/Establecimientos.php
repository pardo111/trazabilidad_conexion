<?php

use App\Http\Controllers\rastreo_module\EstablecimientosController;
use Illuminate\Support\Facades\Route;

Route::prefix('/establecimientos')->group(function () {
        Route::post('/', [EstablecimientosController::class, 'create']);
        Route::get('/', [EstablecimientosController::class, 'getPage']);
        Route::get('/all', [EstablecimientosController::class, 'getAll']);
        Route::get('/{id}', [EstablecimientosController::class, 'getById']);
        Route::patch('/{id}', [EstablecimientosController::class, 'update']);
        Route::delete('/{id}', [EstablecimientosController::class, 'delete']);
    });