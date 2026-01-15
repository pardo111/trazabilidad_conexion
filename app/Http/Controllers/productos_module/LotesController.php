<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\productos_module\LotesService;

class LotesController extends Controller
{
    private LotesService $service;

    public function __construct(LotesService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $nuevo_producto = $this->service->create($data);
            
            return response()->json($nuevo_producto, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


    public function getAll()
    {
        try {
            $productos = $this->service->getAll();
            return response()->json($productos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function getPage(Request $request)
    {
        try {
            $page = $request->query('page');
            // dd($page);
            $productos = $this->service->getPage();
            return response()->json($productos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getById(int $id)
    {
        try {
            $producto  =  $this->service->getById($id);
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
