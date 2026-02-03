<?php

use App\Http\Controllers\productos_module\LotesController;
use Illuminate\Support\Facades\Route;

Route::prefix('/lotes')->group(function () {
    Route::post('/', [LotesController::class, 'create']);
    Route::get('/', [LotesController::class, 'getPage']);
    Route::get('/all', [LotesController::class, 'getAll']);
    Route::get('/{id}', [LotesController::class, 'getById'])->where('id', '[0-9]+');
    Route::patch('/{id}', [LotesController::class, 'update'])->where('id', '[0-9]+');
    Route::delete('/{id}', [LotesController::class, 'delete'])->where('id', '[0-9]+');

    Route::get('/categoria/id/{id}', [LotesController::class, 'getByCategoriaInt']);
    Route::get('/categoria/nombre/{categoria}', [LotesController::class, 'getByCategoriaStr']);
    
    Route::get('/producto/id/{id}', [LotesController::class, 'getByProductoInt']);
    Route::get('/producto/nombre/{producto}', [LotesController::class, 'getByProductoStr']);

    Route::get('/persona/{id}', [LotesController::class, 'getByPersona']);
    Route::get('/siembra', [LotesController::class, 'getOnRangeSiembra']);
    Route::get('/cosecha', [LotesController::class, 'getOnRangeCosecha']);

    Route::post('/upload-photo', [LotesController::class, 'uploadPhoto']);
    
  
    Route::get('/{id}/photo', [LotesController::class, 'getPhoto'])->where('id', '[0-9]+');
});