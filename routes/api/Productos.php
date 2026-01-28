<?php

use App\Http\Controllers\productos_module\ProductosController;
use Illuminate\Support\Facades\Route;

    Route::prefix('/productos')->group(function () {
        Route::post('/', [ProductosController::class, 'create']);
        Route::get('/', [ProductosController::class, 'getPage']);
        Route::get('/all', [ProductosController::class, 'getAll']);
        Route::get('/{id}', [ProductosController::class, 'getById']);
        Route::patch('/{id}', [ProductosController::class, 'update']);
        Route::delete('/{id}', [ProductosController::class, 'delete']);
    });