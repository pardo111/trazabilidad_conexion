<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\PermisosRequest;
use App\Services\personas_module\PermisosService;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "Permisos",
    description: "Gestión de permisos del sistema"
)]
class PermisosController extends Controller
{
    private PermisosService $service;

    public function __construct(PermisosService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/permisos",
        summary: "Crear permisos",
        description: "Crea uno o varios permisos en el sistema.",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["permisos"],
                properties: [
                    new OA\Property(
                        property: "permisos",
                        type: "array",
                        items: new OA\Items(type: "string"),
                        example: ["crear_usuario", "editar_usuario"]
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Permisos creados correctamente"
            ),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(PermisosRequest $request)
    {
        try {
            $permiso = $this->service->create($request->input('permisos'));
            return response()->json(['status' => 'success', 'data' => $permiso], 201);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/permisos/{id}",
        summary: "Actualizar permiso",
        description: "Actualiza el nombre de un permiso existente.",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID del permiso",
                schema: new OA\Schema(type: "integer", example: 3)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "nombre",
                        type: "string",
                        example: "eliminar_usuario"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Permiso actualizado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(PermisosRequest $request, int $id)
    {
        try {
            $permiso_actualizado = $this->service->update($id, $request->all());
            return response()->json(['status' => 'success', 'data' => $permiso_actualizado], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Delete(
        path: "/api/v1/permisos/{id}",
        summary: "Desactivar permiso",
        description: "Desactiva (soft delete) un permiso del sistema.",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 5)
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Permiso desactivado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function desactivate(int $id)
    {
        try {
            $this->service->desactivate($id);
            return response()->json([], 204);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Post(
        path: "/api/v1/permisos/activate",
        summary: "Activar permisos",
        description: "Reactiva uno o varios permisos previamente desactivados.",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["permisos"],
                properties: [
                    new OA\Property(
                        property: "permisos",
                        type: "array",
                        items: new OA\Items(type: "string"),
                        example: ["crear_usuario"]
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Permisos activados correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function activate(PermisosRequest $request)
    {
        try {
            $permiso_restaurado = $this->service->activate($request->input('permisos'));
            return response()->json(['status' => 'success', 'data' => $permiso_restaurado], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/permisos/all",
        summary: "Listar permisos",
        description: "Obtiene el listado completo de permisos del sistema.",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Listado de permisos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAllPermisos()
    {
        try {
            return response()->json(
                ['status' => 'success', 'data' => $this->service->getAllPermisos()],
                200
            );
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/permisos/{id}",
        summary: "Obtener permiso por ID",
        description: "Retorna la información de un permiso específico.",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 2)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Permiso encontrado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getById(int $id)
    {
        try {
            return response()->json(
                ['status' => 'success', 'data' => $this->service->getById($id)],
                200
            );
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }
}
