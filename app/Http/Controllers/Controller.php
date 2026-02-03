<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: "API de Trazabilidad y Conexión",
    version: "1.0.0",
    description: "Documentación oficial de los módulos de Personas, Productos, Rastreo e Inventarios.",
    contact: new OA\Contact(
        email: "soporte@tuempresa.com"
    )
)]
#[OA\Server(
    url: "http://localhost:8000",
    description: "Servidor Local de Desarrollo"
)]
#[OA\SecurityScheme(
    securityScheme: "bearerAuth",
    type: "http",
    scheme: "bearer",
    bearerFormat: "JWT"
)]
abstract class Controller
{
    // ...
}