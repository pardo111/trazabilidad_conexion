<?php

namespace App\Http\Controllers\rastreo_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\rastreo_module\MovimientosInventariosService;

class MovimientosInventariosController extends Controller
{
   
    private MovimientosInventariosService $service;

    public function __construct(MovimientosInventariosService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $nuevo_movimiento_inventario = $this->service->create($data);
            return response()->json($nuevo_movimiento_inventario, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


    public function getAll()
    {
        try {
            $movimiento_inventarios = $this->service->getAll();
            return response()->json($movimiento_inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    
    public function getPage()
    {
        try {
            $movimiento_inventarios = $this->service->getPage();
            return response()->json($movimiento_inventarios, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getById(int $id)
    {
        try {
            $movimiento_inventario  =  $this->service->getById($id);
            return response()->json($movimiento_inventario, 200);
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
