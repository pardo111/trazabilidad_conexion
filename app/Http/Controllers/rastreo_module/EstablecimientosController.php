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
        path: "/api/v1/establecimientos",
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
            // CAMBIO: Se usa validated() para obtener los datos validados del FormRequest
            $data = $request->validated();
            $nuevo_establecimiento = $this->service->create($data);
            return response()->json($nuevo_establecimiento, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/establecimientos/all",
        summary: "Obtener todos los establecimientos sin paginación",
        tags: ["Establecimientos"],
        responses: [
            new OA\Response(response: 200, description: "Listado completo")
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
        path: "/api/v1/establecimientos",
        summary: "Obtener establecimientos paginados",
        tags: ["Establecimientos"],
        responses: [
            new OA\Response(response: 200, description: "Listado paginado")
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
        path: "/api/v1/establecimientos/{id}",
        summary: "Obtener un establecimiento por ID",
        tags: ["Establecimientos"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Encontrado"),
            new OA\Response(response: 404, description: "No encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $establecimiento = $this->service->getById($id);
            return response()->json($establecimiento, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/establecimientos/{id}",
        summary: "Actualizar parcialmente un establecimiento",
        tags: ["Establecimientos"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/EstablecimientosRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Actualizado")
        ]
    )]
    public function update(int $id, EstablecimientosRequest $request)
    {
        try {
            $data = $request->validated();
            $this->service->update($id, $data);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/v1/establecimientos/{id}",
        summary: "Eliminar un establecimiento",
        tags: ["Establecimientos"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Eliminado")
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