<?php

use App\Http\Controllers\DireccionController;
use Illuminate\Support\Facades\Route;

Route::prefix('/direccion')->group(function () {
    Route::get('/departamento', [DireccionController::class, 'getAllDepartamentos']);
    Route::get('/municipio/{id}', [DireccionController::class, 'getByDepartamento']);
    Route::get('/distrito/{id}', [DireccionController::class, 'getByMunicipio']);
});
