<?php

use App\Http\Controllers\rastreo_module\InventariosController;
use Illuminate\Support\Facades\Route;

    Route::prefix('/inventarios')->group(function () {
        Route::post('/', [InventariosController::class, 'create']);
        Route::get('/', [InventariosController::class, 'getPage']);
        Route::get('/all', [InventariosController::class, 'getAll']);
        Route::get('/{id}', [InventariosController::class, 'getById']);
        Route::patch('/{id}', [InventariosController::class, 'update']);
        Route::delete('/{id}', [InventariosController::class, 'delete']);
        Route::get('establecimiento/{id}', [InventariosController::class, 'getByEstablecimiento'])
            ->whereNumber('id');
        Route::get('{id}', [InventariosController::class, 'getByLote'])
            ->whereNumber('id');
        Route::get('codigo/{code}', [InventariosController::class, 'getByCode']);
        Route::get('codigo/buscar/{code}', [InventariosController::class, 'getByLikeCode']);
    });