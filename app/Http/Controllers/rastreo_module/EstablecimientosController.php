<?php

namespace App\Http\Controllers\rastreo_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rastreo_module\EstablecimientosRequest;
use App\Services\rastreo_module\EstablecimientosService;
use OpenApi\Attributes as OA;

class EstablecimientosController extends Controller
{
    private EstablecimientosService $service;

    public function __construct(EstablecimientosService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/establecimientos",
        summary: "Crear un nuevo establecimiento",
        tags: ["Establecimientos"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/EstablecimientosRequest")
        ),
        responses: [
            new OA\Response(response: 201, description: "Establecimiento creado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(EstablecimientosRequest $request)
    {
        try {
            $data = $request->validate();
            $nuevo_establecimiento = $this->service->create($data);
            return response()->json($nuevo_establecimiento, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/establecimientos",
        summary: "Obtener todos los establecimientos",
        tags: ["Establecimientos"],
        responses: [
            new OA\Response(response: 200, description: "Listado de establecimientos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAll()
    {
        try {
            $establecimientos = $this->service->getAll();
            return response()->json($establecimientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/establecimientos/page",
        summary: "Obtener establecimientos paginados",
        tags: ["Establecimientos"],
        responses: [
            new OA\Response(response: 200, description: "Listado paginado de establecimientos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getPage()
    {
        try {
            $establecimientos = $this->service->getPage();
            return response()->json($establecimientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/establecimientos/{id}",
        summary: "Obtener un establecimiento por ID",
        tags: ["Establecimientos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Establecimiento encontrado"),
            new OA\Response(response: 404, description: "Establecimiento no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $establecimiento  =  $this->service->getById($id);
            return response()->json($establecimiento, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/establecimientos/{id}",
        summary: "Actualizar parcialmente un establecimiento",
        tags: ["Establecimientos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/EstablecimientosRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Establecimiento actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, EstablecimientosRequest $request)
    {
        try {
            $data = $request->validate();
            $this->service->update($id, $data);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/establecimientos/{id}",
        summary: "Eliminar un establecimiento",
        tags: ["Establecimientos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Establecimiento eliminado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function delete(int $id)
    {
        try {
            $this->service->delete($id);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
