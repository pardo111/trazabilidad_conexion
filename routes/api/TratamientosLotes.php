<?php

use App\Http\Controllers\productos_module\TratamientosLotesController;
use Illuminate\Support\Facades\Route;

 Route::prefix('/tratamientos-lotes')->group(function () {
        Route::post('/', [TratamientosLotesController::class, 'create']);
        Route::patch('/{id}', [TratamientosLotesController::class, 'update']);
        Route::delete('/{id}', [TratamientosLotesController::class, 'delete']);
    });
  