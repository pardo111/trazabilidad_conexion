<?php

namespace App\Http\Controllers\rastreo_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rastreo_module\InventariosRequest;
use App\Services\rastreo_module\InventariosService;
use OpenApi\Attributes as OA;

class InventariosController extends Controller
{
    private InventariosService $service;

    public function __construct(InventariosService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/inventarios",
        summary: "Crear un inventario",
        tags: ["Inventarios"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/InventariosRequest")
        ),
        responses: [
            new OA\Response(response: 201, description: "Inventario creado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(InventariosRequest $request)
    {
        try {
            $data = $request->validated();
            $nuevo_inventario = $this->service->create($data);
            return response()->json($nuevo_inventario, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    
    #[OA\Get(
        path: "/api/v1/inventarios/{id}",
        summary: "Obtener inventario por ID de Lote",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Inventario encontrado")
        ]
    )]
    public function getByLote(int $id) // CAMBIO: Sincronizado con route:list (rastreo_module\InventariosController@getByLote)
    {
        try {
            $data = $this->service->getByLote($id);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/inventarios/{id}",
        summary: "Actualizar inventario",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/InventariosRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Actualizado")
        ]
    )]
    public function update(int $id, InventariosRequest $request)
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
        path: "/api/v1/inventarios/{id}",
        summary: "Eliminar inventario",
        tags: ["Inventarios"],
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

    // --- Métodos de Búsqueda y Filtrado ---

    #[OA\Get(
        path: "/api/v1/inventarios/establecimiento/{id}",
        summary: "Filtrar por establecimiento",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getByEstablecimiento(int $id)
    {
        try {
            $data = $this->service->getByEstablecimiento($id);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/inventarios/codigo/buscar/{code}",
        summary: "Buscar por coincidencia de código",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(name: "code", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getByLikeCode(string $code)
    {
        try {
            $data = $this->service->getByLikeCode($code);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/inventarios/codigo/{code}",
        summary: "Obtener por código exacto",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(name: "code", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [new OA\Response(response: 200, description: "OK")]
    )]
    public function getByCode(string $code)
    {
        try {
            $data = $this->service->getByCode($code);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}