<?php

use App\Http\Controllers\productos_module\CategoriasController;
use Illuminate\Support\Facades\Route;

Route::prefix('/categorias')
    ->middleware([
        'jwt.auth',
        'jwt.refresh'])
    ->group(function () {
        Route::post('/', [CategoriasController::class, 'create']);
        Route::get('/', [CategoriasController::class, 'getAll']);
        Route::get('/{id}', [CategoriasController::class, 'getById']);
        Route::patch('/{id}', [CategoriasController::class, 'update']);
        Route::delete('/{id}', [CategoriasController::class, 'delete']);
    });