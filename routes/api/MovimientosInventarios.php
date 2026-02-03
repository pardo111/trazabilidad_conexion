<?php

use App\Http\Controllers\rastreo_module\MovimientosInventariosController;
use Illuminate\Support\Facades\Route;

Route::prefix('/movimientos-inventarios')->group(function () {
    Route::post('/', [MovimientosInventariosController::class, 'create']);
    Route::get('/', [MovimientosInventariosController::class, 'getPage']);
    Route::get('/all', [MovimientosInventariosController::class, 'getAll']);
    Route::get('/rastreo/{codigo}', [MovimientosInventariosController::class, 'rastreo']);
    Route::get('/{id}', [MovimientosInventariosController::class, 'getById']);
    Route::patch('/{id}', [MovimientosInventariosController::class, 'update']);
    Route::delete('/{id}', [MovimientosInventariosController::class, 'delete']);
});
