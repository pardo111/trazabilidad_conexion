<?php

namespace App\Http\Controllers\productos_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\productos_module\CategoriaRequest;
use App\Services\productos_module\CategoriasService;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CategoriasController extends Controller
{
    private CategoriasService $service;

    public function __construct(CategoriasService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/categorias",
        summary: "Crear una nueva categoría",
        tags: ["Categorías"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    required: ["nombre"],
                    properties: [
                        new OA\Property(property: "nombre", type: "string", example: "Fertilizantes"),
                        new OA\Property(property: "descripcion", type: "string", example: "Productos para nutrición vegetal")
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Categoría creada correctamente"),
            new OA\Response(response: 500, description: "Error interno del servidor")
        ]
    )]
    public function create(CategoriaRequest $request)
    {
        try {
            $data = $request->validated();            
            $nueva_categoria = $this->service->create($data);
            return response()->json($nueva_categoria, 201);
        } catch (\Throwable $th) {
            return response()->json(['error'], 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/categorias",
        summary: "Obtener todas las categorías",
        tags: ["Categorías"],
        responses: [
            new OA\Response(response: 200, description: "Listado de categorías"),
            new OA\Response(response: 500, description: "Error interno del servidor")
        ]
    )]
    public function getAll()
    {
        try {
            $categorias = $this->service->getAll();
            return response()->json($categorias, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/categorias/{id}",
        summary: "Obtener una categoría por ID",
        tags: ["Categorías"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID de la categoría",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Categoría encontrada"),
            new OA\Response(response: 404, description: "Categoría no encontrada")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $categoria  =  $this->service->getById($id);
            return response()->json($categoria, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/categorias/{id}",
        summary: "Actualizar parcialmente una categoría",
        tags: ["Categorías"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID de la categoría",
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "nombre", type: "string", example: "Herbicidas"),
                        new OA\Property(property: "descripcion", type: "string", example: "Control de malezas")
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(response: 204, description: "Categoría actualizada correctamente"),
            new OA\Response(response: 500, description: "Error interno del servidor")
        ]
    )]
    public function update(int $id, CategoriaRequest $request)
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
        path: "/api/v1/categorias/{id}",
        summary: "Eliminar una categoría",
        tags: ["Categorías"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID de la categoría",
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Categoría eliminada correctamente"),
            new OA\Response(response: 500, description: "Error interno del servidor")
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
