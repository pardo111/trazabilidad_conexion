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
        path: "/api/inventarios",
        summary: "Crear un inventario",
        tags: ["Inventarios"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/InventariosRequest")
        ),
        responses: [
            new OA\Response(response: 201, description: "Inventario creado correctamente"),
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
        path: "/api/inventarios",
        summary: "Obtener todos los inventarios",
        tags: ["Inventarios"],
        responses: [
            new OA\Response(response: 200, description: "Listado de inventarios"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAll()
    {
        try {
            $inventarios = $this->service->getAll();
            return response()->json($inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/inventarios/page",
        summary: "Obtener inventarios paginados",
        tags: ["Inventarios"],
        responses: [
            new OA\Response(response: 200, description: "Listado paginado de inventarios"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getPage()
    {
        try {
            $inventarios = $this->service->getPage();
            return response()->json($inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/inventarios/{id}",
        summary: "Obtener inventario por ID",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Inventario encontrado"),
            new OA\Response(response: 404, description: "Inventario no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $inventario  =  $this->service->getById($id);
            return response()->json($inventario, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/inventarios/{id}",
        summary: "Actualizar parcialmente un inventario",
        tags: ["Inventarios"],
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
            content: new OA\JsonContent(ref: "#/components/schemas/InventariosRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Inventario actualizado"),
            new OA\Response(response: 500, description: "Error interno")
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
        path: "/api/inventarios/{id}",
        summary: "Eliminar un inventario",
        tags: ["Inventarios"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Inventario eliminado"),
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

    public function getByEstablecimiento(int $id)
    {
        try {
            $data = $this->service->getByEstablecimiento($id);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getByLote(int $id)
    {
        try {
            $data = $this->service->getByLote($id);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getByLikeCode(string $code)
    {
        try {
            $data = $this->service->getByLikeCode($code);
            return response()->json($data, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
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
