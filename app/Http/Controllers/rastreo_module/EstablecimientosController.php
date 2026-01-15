<?php

namespace App\Http\Controllers\rastreo_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\rastreo_module\EstablecimientosService;

class EstablecimientosController extends Controller
{

    private EstablecimientosService $service;

    public function __construct(EstablecimientosService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $nuevo_establecimiento = $this->service->create($data);
            return response()->json($nuevo_establecimiento, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


    public function getAll()
    {
        try {
            $establecimientos = $this->service->getAll();
            return response()->json($establecimientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    
    public function getPage()
    {
        try {
            $establecimientos = $this->service->getPage();
            return response()->json($establecimientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getById(int $id)
    {
        try {
            $establecimiento  =  $this->service->getById($id);
            return response()->json($establecimiento, 200);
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
