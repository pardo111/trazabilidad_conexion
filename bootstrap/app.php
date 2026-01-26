<?php

use App\Http\Middleware\is_first_login;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isDriver;
use App\Http\Middleware\isFarmer;
use App\Http\Middleware\JwtFromCookie;
use App\Http\Middleware\RegistrarActividad;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\HandleCors;
use Tymon\JWTAuth\Http\Middleware\Authenticate;
use Tymon\JWTAuth\Http\Middleware\RefreshToken;


try {

    return Application::configure(basePath: dirname(__DIR__))
        ->withRouting(
            api: __DIR__ . '/../routes/api.php',
            commands: __DIR__ . '/../routes/console.php',
            health: '/up',
        )
        ->withMiddleware(function (Middleware $middleware) {
            // $middleware->prepend(HandleCors::class);
            $middleware->alias([
                'jwt.auth' => Authenticate::class,
                'jwt.refresh' => RefreshToken::class,
                'jwt.cookie' => JwtFromCookie::class, 
                'isAdmin'=> isAdmin::class,
                'isDriver'=> isDriver::class,
                'isFarmer'=>isFarmer::class,
                'is_first_login'=>is_first_login::class,
                'RegistrarActividad'=>RegistrarActividad::class,
                'CSP'=> \App\Http\Middleware\ContentSecurityPolicy::class,
            ]);
        })
        ->withExceptions(function (Exceptions $exceptions): void {
            //
        })->create();
} catch (\Throwable $e) {
    header('Content-Type: text/plain');
    echo "Error en Bootstrap: " . $e->getMessage() . "\n";
    echo "En archivo: " . $e->getFile() . " línea " . $e->getLine() . "\n";
    echo $e->getTraceAsString();
    exit;
}
