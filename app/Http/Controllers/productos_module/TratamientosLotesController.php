<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\productos_module\TratamientosLotesRequest;
use App\Services\productos_module\TratamientosLotesService;
use OpenApi\Attributes as OA;

class TratamientosLotesController extends Controller
{
    private TratamientosLotesService $service;

    public function __construct(TratamientosLotesService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/tratamientos-lotes",
        summary: "Asignar tratamientos a un lote",
        tags: ["Tratamientos por Lote"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/TratamientosLotesRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Tratamientos asignados correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(TratamientosLotesRequest $request)
    {
        try {
            $data = $request->validated();
            $id_lote = $data['id_lote'];
            $tratamientos = $data["tratamientos"];

            $tratamientos = $this->service->create($id_lote, $tratamientos);
            return response()->json($tratamientos, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/tratamientos-lotes/{id_lote}",
        summary: "Actualizar tratamientos asignados a un lote",
        tags: ["Tratamientos por Lote"],
        parameters: [
            new OA\Parameter(
                name: "id_lote",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/TratamientosLotesRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 204, description: "Tratamientos actualizados"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id_lote, TratamientosLotesRequest $request)
    {
        try {
            $data = $request->validated();
            $tratamientos = $data["tratamientos"];
            $this->service->update($id_lote, $tratamientos);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Delete(
        path: "/api/v1/tratamientos-lotes/{id}",
        summary: "Eliminar un registro de tratamiento por lote",
        tags: ["Tratamientos por Lote"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Registro eliminado"),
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

    #[OA\Get(
        path: "/api/v1/tratamientos-lotes/lote/{lote_id}",
        summary: "Obtener todos los tratamientos de un lote",
        tags: ["Tratamientos por Lote"],
        parameters: [
            new OA\Parameter(
                name: "lote_id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Listado de tratamientos del lote"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAllLote(int $lote_id)
    {
        try {
            $tratamientos = $this->service->getAllLote($lote_id);
            return response()->json($tratamientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
