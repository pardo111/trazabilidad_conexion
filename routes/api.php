<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Mail\MailController;
use App\Http\Controllers\Otp;
use App\Http\Controllers\personas_module\AuthController;
use App\Http\Controllers\personas_module\PersonasController;
use App\Http\Controllers\personas_module\TelefonosPersonaController;
use App\Http\Controllers\personas_module\CorreoPersonaController;
use App\Http\Controllers\personas_module\PermisosController;
use App\Http\Controllers\personas_module\UserController;
use App\Http\Controllers\productos_module\CategoriasController;
use App\Http\Controllers\productos_module\LotesController;
use App\Http\Controllers\productos_module\ProductosController;
use App\Http\Controllers\productos_module\TratamientosController;
use App\Http\Controllers\productos_module\TratamientosLotesController;
use App\Http\Controllers\rastreo_module\EstablecimientosController;
use App\Http\Controllers\rastreo_module\InventariosController;
use App\Http\Controllers\rastreo_module\MovimientosInventariosController;
use App\Http\Controllers\rastreo_module\RegistroInventarioController;
use Illuminate\Support\Facades\Route;


Route::prefix('v1')->group(function () {

    Route::prefix('users')->group(function () {
        Route::get('/', [UserController::class, 'getUserPage']);
        Route::get('/{id}', [UserController::class, 'getById']);
        Route::post('/', [UserController::class, 'create']);
        Route::patch('/{id}', [UserController::class, 'update']);
        Route::get('/search/email/{email}', [UserController::class, 'getLikeEmail']);
        Route::get('/search/dui/{dui}', [UserController::class, 'getLikeDui']);
        Route::get('/search/nombre/{nombre}', [UserController::class, 'getLikeNombre']);
        Route::get('/search/apellido/{apellido}', [UserController::class, 'getLikeApellido']);
        Route::get('/search/municipio/{municipio}', [UserController::class, 'getLikeMunicipio']);
    });

    Route::post('/code-security', [MailController::class, 'sendCode']);
    Route::post('/check-code-security', [MailController::class, 'checkCode']);
    Route::post('/reset-password', [UserController::class, 'resetPassword']);

    Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect']);
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback']);

    Route::prefix('/reset-password')->group(function () {
        Route::post('/reset', [Otp::class, 'resetWithOtp']);
        Route::post('/get-code', [Otp::class, 'sendOtp']);
    });

    Route::prefix('/categorias')->group(function () {
        Route::post('/', [CategoriasController::class, 'create']);
        Route::get('/', [CategoriasController::class, 'getAll']);
        Route::get('/{id}', [CategoriasController::class, 'getById']);
        Route::patch('/{id}', [CategoriasController::class, 'update']);
        Route::delete('/{id}', [CategoriasController::class, 'delete']);
    });

    Route::prefix('/productos')->group(function () {
        Route::post('/', [ProductosController::class, 'create']);
        Route::get('/', [ProductosController::class, 'getPage']);
        Route::get('/all', [ProductosController::class, 'getAll']);
        Route::get('/{id}', [ProductosController::class, 'getById']);
        Route::patch('/{id}', [ProductosController::class, 'update']);
        Route::delete('/{id}', [ProductosController::class, 'delete']);
    });

    Route::prefix('/movimientos-inventarios')->group(function () {
        Route::post('/', [MovimientosInventariosController::class, 'create']);
        Route::get('/', [MovimientosInventariosController::class, 'getPage']);
        Route::get('/all', [MovimientosInventariosController::class, 'getAll']);
        Route::get('/{id}', [MovimientosInventariosController::class, 'getById']);
        Route::patch('/{id}', [MovimientosInventariosController::class, 'update']);
        Route::delete('/{id}', [MovimientosInventariosController::class, 'delete']);
    });
    Route::prefix('/establecimientos')->group(function () {
        Route::post('/', [EstablecimientosController::class, 'create']);
        Route::get('/', [EstablecimientosController::class, 'getPage']);
        Route::get('/all', [EstablecimientosController::class, 'getAll']);
        Route::get('/{id}', [EstablecimientosController::class, 'getById']);
        Route::patch('/{id}', [EstablecimientosController::class, 'update']);
        Route::delete('/{id}', [EstablecimientosController::class, 'delete']);
    });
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

    Route::prefix('/registro-inventarios')->group(function () {
        Route::get('/', [RegistroInventarioController::class, 'getPage']);
        Route::get('/all', [RegistroInventarioController::class, 'getAll']);
    });
    Route::prefix('/tratamientos')->group(function () {
        Route::post('/', [TratamientosController::class, 'create']);
        Route::get('/', [TratamientosController::class, 'getAll']);
        Route::get('/{id}', [TratamientosController::class, 'getById']);
        Route::patch('/{id}', [TratamientosController::class, 'update']);
        Route::delete('/{id}', [TratamientosController::class, 'delete']);
    });

    Route::prefix('/tratamientos-lotes')->group(function () {
        Route::post('/', [TratamientosLotesController::class, 'create']);
        Route::patch('/{id}', [TratamientosLotesController::class, 'update']);
        Route::delete('/{id}', [TratamientosLotesController::class, 'delete']);
    });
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
    Route::prefix('telefonos_persona')->group(function () {
        //POST Routes
        Route::post('/', [TelefonosPersonaController::class, 'create']);

        //DELETE Routes
        Route::delete('/{id}', [TelefonosPersonaController::class, 'delete']);

        //PUT/PATCH Routes
        Route::patch('/{id}', [TelefonosPersonaController::class, 'update']);

        //GET Routes
        Route::get('/{id}', [TelefonosPersonaController::class, 'findById']);
        Route::get('/exacto/{telefono}', [TelefonosPersonaController::class, 'getPersonaByTelefono']);
        Route::get('/parcial/{telefono}', [TelefonosPersonaController::class, 'getPersonaByTelefonoLike']);
    });
    Route::post('/login', [AuthController::class, 'login']);
    Route::prefix('personas')->group(function () {


        //POST Routes
        Route::post('/', [PersonasController::class, 'create']);
        Route::post('/activate', [PersonasController::class, 'activate']);
        Route::post('/fully', [PersonasController::class, 'createFully']);

        //GET Routes
        Route::get('/all', [PersonasController::class, 'getAllPersonas']);
        Route::get('/{id}', [PersonasController::class, 'getPersonaById']);

        //PUT/PATCH/DELETE Routes
        Route::patch('/{id}', [PersonasController::class, 'update']);
        Route::delete('/{id}', [PersonasController::class, 'desactivate']);
    });
    Route::prefix('auth')
        ->middleware([
            'jwt.cookie',
            'jwt.auth',
            'isAdmin',
            'RegistrarActividad:GET,POST,PATCH,DELETE',
            // 'CSP'
        ])
        ->group(function () {


            Route::post('/foto', [LotesController::class, 'uploadPhoto']);
            Route::get('/foto/{id_lote}', [LotesController::class, 'getPhoto']);


            Route::post('/foto-perfil', [UserController::class, 'guardarFotoPerfil']);
            Route::get('/foto-perfil/{id_user}', [UserController::class, 'obtenerFotoPerfil']);




            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('refresh', [AuthController::class, 'refresh']);
            Route::post('me', [AuthController::class, 'me']);
        });


    //funciona
    Route::prefix('correos_persona')->group(function () {
        //POST Routes
        Route::post('/', [CorreoPersonaController::class, 'create']);
        Route::post('/activate', [CorreoPersonaController::class, 'activate']);

        //DELETE Routes
        Route::delete('/{id}', [CorreoPersonaController::class, 'desactivate']);

        //PUT/PATCH Routes
        Route::patch('/{id}', [CorreoPersonaController::class, 'update']);

        //GET Routes
        Route::get('/exacto/{email}', [CorreoPersonaController::class, 'findByEmail']);
        Route::get('/parcial/{email}', [CorreoPersonaController::class, 'findByEmailLike']);
    });
    // jaala
    Route::prefix('permisos')->group(function () {
        //POST Routes
        Route::post('/', [PermisosController::class, 'create']);
        Route::post('/activate', [PermisosController::class, 'activate']);


        //PATCH Routes
        Route::patch('/{id}', [PermisosController::class, 'update']);


        //DELETE Routes
        Route::delete('/{id}', [PermisosController::class, 'desactivate']);


        //GET Routes
        Route::get('/all', [PermisosController::class, 'getAllPermisos']);
        Route::get('/{id}', [PermisosController::class, 'getById']);
    });
});









































/*autor: Ricardo Presentacion
*/
