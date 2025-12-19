<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Requests\personas_module\PersonasReq;
use App\Services\personas_module\PersonasService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\ActivateReq;
use App\Http\Requests\personas_module\UpdatePersonaRequest;
use App\Models\personas_module\Personas;

/**
 * 
 * @author Ricardo
 * @notes Controlador para la gestión de personas, faltaria probar con datos erroneos y similares los endpoints,
 *         pero los endpoints funcionan correctamente con datos como se esperan...
 */
class PersonasController extends Controller
{

    protected $service;

    public function __construct(PersonasService $service)
    {
        $this->service = $service;
    }


    /**
     * Summary of create
     * @param PersonasReq $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 201 correctamente.
     *
     */
    public function create(PersonasReq $request)
    {
        try {
            $data = $request->validated();
            $persona = $this->service->create($data);
            return response()->json(
                [
                    'data' => $persona
                ],
                201
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }



    /** Summary of update
     * @param int $id
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-01
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function update(int $id, UpdatePersonaRequest $request)
    {
        try {
            $data = $request->all();
            $persona = $this->service->update($id, $data);
            return response()->json(
                [
                    'data' => $persona
                ],
                200
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }


    /**   
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function getPersonaById(int $id)
    {
        try {
            $persona = $this->service->getPersonaById($id);
            return response()->json(
                [
                    'data' => $persona
                ],
                200
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => "persona no hallada"
            ], 500);
        }
    }


    /**     
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-11-30
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function desactivate(int $id)
    {
        try {
            $this->service->desactivate($id);
            return response()->json(
                [],
                204
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**     
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-04
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function activate(ActivateReq $request)
    {
        try {
            $DUI = $request->input('DUI');
            $persona = $this->service->activate($DUI);
            return response()->json(
                [
                    'data' => $persona
                ],
                200
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }

    /**     
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-05
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     *
     */
    public function getAllPersonas()
    {
        try {
            $personas = $this->service->getAllPersonas();
            return response()->json(
                [
                    'data' => $personas
                ],
                200
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }




    public function createFully(Request $request)
    {
        try {
            $data = $request->all();
            $persona = $this->service->createFully($data);
            return response()->json(
                [
                    'data' => $persona
                ],
                201
            );
        } catch (\Throwable $th) {
            return response()->json([
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
