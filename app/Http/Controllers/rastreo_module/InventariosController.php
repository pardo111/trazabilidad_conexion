<?php

namespace App\Http\Controllers\rastreo_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\rastreo_module\InventariosService;

class InventariosController extends Controller
{
    

    private InventariosService $service;

    public function __construct(InventariosService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $nuevo_inventario = $this->service->create($data);
            return response()->json($nuevo_inventario, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


    public function getAll()
    {
        try {
            $inventarios = $this->service->getAll();
            return response()->json($inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    
    public function getPage()
    {
        try {
            $inventarios = $this->service->getPage();
            return response()->json($inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getById(int $id)
    {
        try {
            $inventario  =  $this->service->getById($id);
            return response()->json($inventario, 200);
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
