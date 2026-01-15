<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\productos_module\TratamientosService;

class TratamientosController extends Controller
{
    
    private TratamientosService $service;

    public function __construct(TratamientosService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();            
            $nueva_tratamiento = $this->service->create($data);
            return response()->json($nueva_tratamiento, 201);
        } catch (\Throwable $th) {
            return response()->json(['error'], 500);
        }
    }


    public function getAll()
    {
        try {
            $tratamientos = $this->service->getAll();
            return response()->json($tratamientos, 200);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }
    public function getById(int $id)
    {
        try {
            $tratamiento  =  $this->service->getById($id);
            return response()->json($tratamiento, 200);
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
