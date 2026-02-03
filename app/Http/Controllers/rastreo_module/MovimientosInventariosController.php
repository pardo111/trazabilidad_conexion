<?php

namespace App\Http\Controllers\rastreo_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\rastreo_module\MovimientosInventariosRequest;
use App\Services\rastreo_module\MovimientosInventariosService;
use OpenApi\Attributes as OA;

class MovimientosInventariosController extends Controller
{
    private MovimientosInventariosService $service;

    public function __construct(MovimientosInventariosService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/movimientos-inventarios",
        summary: "Registrar un movimiento de inventario",
        tags: ["Movimientos Inventarios"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/MovimientosInventariosRequest")
        ),
        responses: [
            new OA\Response(response: 201, description: "Movimiento registrado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(MovimientosInventariosRequest $request)
    {
        try {
            $data = $request->validated();
            $nuevo_movimiento_inventario = $this->service->create($data);
            return response()->json($nuevo_movimiento_inventario, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/movimientos-inventarios",
        summary: "Obtener todos los movimientos de inventario",
        tags: ["Movimientos Inventarios"],
        responses: [
            new OA\Response(response: 200, description: "Listado de movimientos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAll()
    {
        try {
            $movimiento_inventarios = $this->service->getAll();
            return response()->json($movimiento_inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/movimientos-inventarios/page",
        summary: "Obtener movimientos de inventario paginados",
        tags: ["Movimientos Inventarios"],
        responses: [
            new OA\Response(response: 200, description: "Listado paginado de movimientos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getPage()
    {
        try {
            $movimiento_inventarios = $this->service->getPage();
            return response()->json($movimiento_inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/movimientos-inventarios/{id}",
        summary: "Obtener un movimiento de inventario por ID",
        tags: ["Movimientos Inventarios"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Movimiento encontrado"),
            new OA\Response(response: 404, description: "Movimiento no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $movimiento_inventario = $this->service->getById($id);
            return response()->json($movimiento_inventario, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/movimientos-inventarios/{id}",
        summary: "Actualizar parcialmente un movimiento de inventario",
        tags: ["Movimientos Inventarios"],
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
            content: new OA\JsonContent(ref: "#/components/schemas/MovimientosInventariosRequest")
        ),
        responses: [
            new OA\Response(response: 204, description: "Movimiento actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, MovimientosInventariosRequest $request)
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
        path: "/api/movimientos-inventarios/{id}",
        summary: "Eliminar un movimiento de inventario",
        tags: ["Movimientos Inventarios"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Movimiento eliminado"),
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


    public function rastreo (string $codigo){
        try {
            $rastreo = $this->service->rastreo($codigo);
            return response()->json($rastreo, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
