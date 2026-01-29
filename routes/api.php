<?php

use App\Http\Controllers\Mail\MailController;
use App\Http\Controllers\personas_module\AuthController;
use App\Http\Controllers\personas_module\UserController;
use App\Http\Controllers\rastreo_module\RegistroInventarioController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {

    require __DIR__ . '/api/Auth.php';
    require __DIR__ . '/api/Direccion.php';
    require __DIR__ . '/api/Categorias.php';
    require __DIR__ . '/api/CorreosPersona.php';
    require __DIR__ . '/api/Establecimientos.php';
    require __DIR__ . '/api/Inventarios.php';
    require __DIR__ . '/api/Lotes.php';
    require __DIR__ . '/api/MovimientosInventarios.php';
    require __DIR__ . '/api/Otp.php';
    require __DIR__ . '/api/Permisos.php';
    require __DIR__ . '/api/Personas.php';
    require __DIR__ . '/api/Productos.php';
    require __DIR__ . '/api/TelefonosPersona.php';
    require __DIR__ . '/api/Tratamientos.php';
    require __DIR__ . '/api/TratamientosLotes.php';
    require __DIR__ . '/api/Users.php';

    Route::post('/code-security', [MailController::class, 'sendCode']);
    Route::post('/check-code-security', [MailController::class, 'checkCode']);
    Route::post('/reset-password', [UserController::class, 'resetPassword']);
    Route::prefix('/registro-inventarios')->group(function () {
        Route::get('/', [RegistroInventarioController::class, 'getPage']);
        Route::get('/all', [RegistroInventarioController::class, 'getAll']);
    });

    Route::post('/login', [AuthController::class, 'login']);
});









































/*autor: Ricardo Presentacion
*/
