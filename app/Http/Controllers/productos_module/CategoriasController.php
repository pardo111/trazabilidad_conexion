<?php

namespace App\Http\Controllers\productos_module;

use App\Http\Controllers\Controller;
use App\Services\productos_module\CategoriasService;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    private CategoriasService $service;

    public function __construct(CategoriasService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();            
            $nueva_categoria = $this->service->create($data);
            return response()->json($nueva_categoria, 201);
        } catch (\Throwable $th) {
            return response()->json(['error'], 500);
        }
    }


    public function getAll()
    {
        try {
            $categorias = $this->service->getAll();
            return response()->json($categorias, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getById(int $id)
    {
        try {
            $categoria  =  $this->service->getById($id);
            return response()->json($categoria, 200);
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
    public function delete  (int $id)
    {
        try {
            $this->service->delete($id);
            return response()->noContent();
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
}
