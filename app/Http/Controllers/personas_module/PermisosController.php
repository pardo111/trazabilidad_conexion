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
        path: "/api/permisos",
        summary: "Crear permisos",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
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
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Permisos creados correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(PermisosRequest $request)
    {
        $data = $request->all();
        try {
            $permiso = $this->service->create($data['permisos']);
            return response()->json(['status' => 'success', 'data' => $permiso], 201);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Patch(
        path: "/api/permisos/{id}",
        summary: "Actualizar permiso",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "nombre", type: "string", example: "editar_usuario")
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(response: 200, description: "Permiso actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(PermisosRequest $request, int $id)
    {
        $data = $request->all();
        try {
            $permiso_actualizado = $this->service->update($id, $data);
            return response()->json(['status' => 'success', 'data' => $permiso_actualizado], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Delete(
        path: "/api/permisos/{id}",
        summary: "Desactivar permiso",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Permiso desactivado"),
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
        path: "/api/permisos/activate",
        summary: "Activar permisos",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: "permisos",
                            type: "array",
                            items: new OA\Items(type: "string"),
                            example: ["crear_usuario"]
                        )
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(response: 200, description: "Permisos activados"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function activate(PermisosRequest $request)
    {
        $data = $request->all();
        try {
            $permiso_restaurado = $this->service->activate($data['permisos']);
            return response()->json(['status' => 'success', 'data' => $permiso_restaurado], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/permisos",
        summary: "Listar permisos",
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
            return response()->json(['status' => 'success', 'data' => $this->service->getAllPermisos()], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/permisos/{id}",
        summary: "Obtener permiso por ID",
        tags: ["Permisos"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Permiso encontrado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getById(int $id)
    {
        try {
            return response()->json(['status' => 'success', 'data' => $this->service->getById($id)], 200);
        } catch (\Throwable $th) {
            return response()->json(['status' => 'error', 'message' => $th->getMessage()], 500);
        }
    }
}
