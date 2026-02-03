<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\productos_module\TratamientosRequest;
use App\Services\productos_module\TratamientosService;
use OpenApi\Attributes as OA;

class TratamientosController extends Controller
{
    private TratamientosService $service;

    public function __construct(TratamientosService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/tratamientos",
        summary: "Crear un nuevo tratamiento",
        tags: ["Tratamientos"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/TratamientosRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Tratamiento creado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(TratamientosRequest $request)
    {
        try {
            $data = $request->validated();
            $nueva_tratamiento = $this->service->create($data);
            return response()->json($nueva_tratamiento, 201);
        } catch (\Throwable $th) {
            return response()->json(['error'], 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/tratamientos",
        summary: "Obtener todos los tratamientos",
        tags: ["Tratamientos"],
        responses: [
            new OA\Response(response: 200, description: "Listado de tratamientos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAll()
    {
        try {
            $tratamientos = $this->service->getAll();
            return response()->json($tratamientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/tratamientos/{id}",
        summary: "Obtener un tratamiento por ID",
        tags: ["Tratamientos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Tratamiento encontrado"),
            new OA\Response(response: 404, description: "Tratamiento no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $tratamiento = $this->service->getById($id);
            return response()->json($tratamiento, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/tratamientos/{id}",
        summary: "Actualizar parcialmente un tratamiento",
        tags: ["Tratamientos"],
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
            content: [
                new OA\JsonContent(ref: "#/components/schemas/TratamientosRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 204, description: "Tratamiento actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, TratamientosRequest $request)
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
        path: "/api/v1/tratamientos/{id}",
        summary: "Eliminar un tratamiento",
        tags: ["Tratamientos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Tratamiento eliminado"),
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
