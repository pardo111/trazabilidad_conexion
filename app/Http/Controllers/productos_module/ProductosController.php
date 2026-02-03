<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\productos_module\ProductosRequest;
use App\Services\productos_module\ProductosService;
use OpenApi\Attributes as OA;

class ProductosController extends Controller
{
    private ProductosService $service;

    public function __construct(ProductosService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/productos",
        summary: "Crear un nuevo producto",
        tags: ["Productos"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/ProductosRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Producto creado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(ProductosRequest $request)
    {
        try {
            $data = $request->validated();
            $nuevo_producto = $this->service->create($data);
            return response()->json($nuevo_producto, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/productos/all",
        summary: "Obtener todos los productos",
        tags: ["Productos"],
        responses: [
            new OA\Response(response: 200, description: "Listado de productos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAll()
    {
        try {
            $productos = $this->service->getAll();
            $productos->load('categorias');
            return response()->json($productos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/productos/paginado",
        summary: "Obtener productos paginados",
        tags: ["Productos"],
        responses: [
            new OA\Response(response: 200, description: "Listado paginado de productos"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getPage()
    {
        try {
            $productos = $this->service->getPage();
            $productos->load('categorias');
            return response()->json($productos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Get(
        path: "/api/v1/productos/{id}",
        summary: "Obtener un producto por ID",
        tags: ["Productos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Producto encontrado"),
            new OA\Response(response: 404, description: "Producto no encontrado")
        ]
    )]
    public function getById(int $id)
    {
        try {
            $producto = $this->service->getById($id);
            $producto->load('categorias');
            return response()->json($producto, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    #[OA\Patch(
        path: "/api/v1/productos/{id}",
        summary: "Actualizar parcialmente un producto",
        tags: ["Productos"],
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
                new OA\JsonContent(ref: "#/components/schemas/ProductosRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 204, description: "Producto actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, ProductosRequest $request)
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
        path: "/api/v1/productos/{id}",
        summary: "Eliminar un producto",
        tags: ["Productos"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 204, description: "Producto eliminado"),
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
