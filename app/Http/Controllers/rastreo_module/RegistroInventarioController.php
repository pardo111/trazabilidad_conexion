<?php

namespace App\Http\Controllers\rastreo_module;

use App\Http\Controllers\Controller;
use App\Models\registroInventario;
use App\Services\rastreo_module\RegistroInventarios;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class RegistroInventarioController extends Controller
{
    private RegistroInventarios $service;

    public function __construct(RegistroInventarios $service){
        $this->service = $service;
    }

    #[OA\Get(
        path: "/api/v1/registro-inventarios/all",
        summary: "Obtener el historial completo de registros de inventario (Sin paginar)",
        tags: ["Registro Inventario"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Listado completo del registro de inventarios"
            ),
            new OA\Response(
                response: 500,
                description: "Error interno"
            )
        ]
    )]
    public function getAll()
    {
        return $this->service->getAll();
    }

    #[OA\Get(
        path: "/api/v1/registro-inventarios",
        summary: "Obtener el historial de registros de inventario paginado",
        tags: ["Registro Inventario"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Listado paginado del registro de inventarios"
            ),
            new OA\Response(
                response: 500,
                description: "Error interno"
            )
        ]
    )]
    public function getPage()
    {
        return $this->service->getPage();
    }
}