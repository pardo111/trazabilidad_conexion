<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\productos_module\ProductosService;

class ProductosController extends Controller
{
    private ProductosService $service;

    public function __construct(ProductosService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $nuevo_producto = $this->service->create($data);
            dd($nuevo_producto);
            return response()->json($nuevo_producto, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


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
    public function getById(int $id)
    {
        try {
            $producto  =  $this->service->getById($id);
            $producto->load('categorias');
            return response()->json($producto, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function update(int $id, Request $request)
    {
        try {
            $data = $request->all();
            $this->service->update($id, $data);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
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
