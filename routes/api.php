<?php

use App\Http\Controllers\PersonasController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {

    Route::get('/meme', function () {
        return "holi salgo uwu";
    });



    Route::prefix('personas')->group(function () {

        Route::post('/',[PersonasController::class, 'create']);
    });
});
