<?php

namespace App\Http\Controllers;

use App\Models\Departamentos;
use App\Models\Distrito;
use App\Models\Municipio;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class DireccionController extends Controller
{
    #[OA\Get(
        path: "/api/v1/direccion/departamento",
        summary: "Obtener todos los departamentos",
        tags: ["Dirección"],
        responses: [
            new OA\Response(response: 200, description: "Lista de departamentos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAllDepartamentos()
    {
        return Departamentos::all();
    }

    #[OA\Get(
        path: "/api/v1/direccion/municipio/{id}",
        summary: "Obtener municipios por ID de departamento",
        tags: ["Dirección"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "ID del departamento",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Lista de municipios con su departamento"),
            new OA\Response(response: 404, description: "Departamento no encontrado")
        ]
    )]
    public function getByDepartamento(int $id)
    {
        return Municipio::with(['departamento'])->where('departamento_id', $id)->get();
    }

    #[OA\Get(
        path: "/api/v1/direccion/distrito/{id}",
        summary: "Obtener distritos por ID de municipio",
        tags: ["Dirección"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                description: "ID del municipio",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Lista de distritos con su municipio"),
            new OA\Response(response: 404, description: "Municipio no encontrado")
        ]
    )]
    public function getByMunicipio(int $id)
    {
        return Distrito::with(['municipio'])->where('municipio_id', $id)->get();
    }
}