<?php
use App\Http\Controllers\productos_module\LotesController;
use Illuminate\Support\Facades\Route;

Route::prefix('/lotes')->group(function () {
        Route::post('/', [LotesController::class, 'create']);
        Route::get('/', [LotesController::class, 'getPage']);
        Route::get('/all', [LotesController::class, 'getAll']);
        Route::get('/{id}', [LotesController::class, 'getById']);
        Route::patch('/{id}', [LotesController::class, 'update']);
        Route::delete('/{id}', [LotesController::class, 'delete']);
        Route::get('lotes/categoria/id/{id}', [LotesController::class, 'getByCategoriaInt']);
        Route::get('lotes/categoria/nombre/{categoria}', [LotesController::class, 'getByCategoriaStr']);
        Route::get('lotes/producto/id/{id}', [LotesController::class, 'getByProductoInt']);
        Route::get('lotes/producto/nombre/{producto}', [LotesController::class, 'getByProductoStr']);
        Route::get('lotes/persona/{id}', [LotesController::class, 'getByPersona']);
        Route::get('lotes/siembra/rango', [LotesController::class, 'getOnRangeSiembra']);
        Route::get('lotes/cosecha/rango', [LotesController::class, 'getOnRangeCosecha']);
    });