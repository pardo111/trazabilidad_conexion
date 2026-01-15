<?php

namespace App\Http\Controllers\productos_module;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\productos_module\TratamientosLotesService;

class TratamientosLotesController extends Controller
{
    private TratamientosLotesService $service;

    public function __construct(TratamientosLotesService $service)
    {
        $this->service = $service;
    }

    public function create(Request $request)
    {
        try {
            $data = $request->all();
            $id_lote = $data['id_lote'];
            $tratamientos = $data["tratamientos"];

            $tratamientos = $this->service->create($id_lote, $tratamientos);
            return response()->json($tratamientos, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }

    public function update(int $id, Request $request)
    {
        try {
            $data = $request->all();
            $id_lote = $data['id_lote'];
            $tratamientos = $data["tratamientos"];
            $this->service->update($id, $tratamientos);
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
