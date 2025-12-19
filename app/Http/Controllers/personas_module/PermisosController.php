<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\PermisosRequest;
use App\Services\personas_module\PermisosService;
use Illuminate\Http\Request;

class PermisosController extends Controller
{
    private $service;
    //Inyección de dependencias
    public function __construct(PermisosService $service)
    {
        $this->service = $service;
    }


    /**
     * Crea un nuevo permiso.
     *
     * @param PermisosRequest $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 201 correctamente.
     * 
     */
    public function create(PermisosRequest $request)
    {
        $data = $request->all();
        try {
            $permiso =  $this->service->create($data['permisos']);

            return response()->json([
                'status' => 'success',
                'data' => $permiso
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error creating permiso: ' . $th->getMessage()
            ], 500);
        }
    }


    /** 
     * Actualiza un permiso por ID.
     *
     * @param PermisosRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function update(PermisosRequest $request, $id)
    {
        $data = $request->all();
        try {
            $permiso_actualizado = $this->service->update($id, $data);
            return response()->json([
                'status' => 'success',
                'data' => $permiso_actualizado
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error updating permiso: ' . $th->getMessage()
            ], 500);
        }
    }


    /**
     * Desactiva un permiso por ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     * 
     */
    public function desactivate(int $id)
    {
        try {
            $this->service->desactivate($id);
            return response()->json([], 204);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error desactivating permiso: ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Restaura un permiso desactivado.
     *
     * @param PermisosRequest $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function activate(PermisosRequest $request)
    {
        $data = $request->all();
        try {
            $permiso_restaurado = $this->service->activate($data['permisos']);
            return response()->json([
                'status' => 'success',
                'data' => $permiso_restaurado
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error activating permiso: ' . $th->getMessage()
            ], 500);
        }
    }


    /**
     * Obtiene todos los permisos activos.
     *
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function getAllPermisos()
    {
        try {
            return response()->json([
                'status' => 'success',
                'data' => $this->service->getAllPermisos()
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error fetching permisos: ' . $th->getMessage()
            ], 500);
        }
    }



    /**
     * Obtiene un permiso por ID.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     * 
     */
    public function getById(int $id)
    {
        try {
            return response()->json([
                "status" => "success",
                "data" => $this->service->getById($id)
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 'error',
                'message' => 'Error fetching permiso by ID: ' . $th->getMessage()
            ], 500);
        }
    }
}





































/*
autor: Ricardo Presentacion
*/