<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\CorreoPersonaRequest;
use Illuminate\Http\Request;
use \App\Services\personas_module\CorreoPersonaService;
use App\Services\personas_module\UserService;

class CorreoPersonaController extends Controller
{
    private $correoPersonaService;
     /**
     * Constructor de la clase inyectando el servicio CorreoPersonaService
     */
    public function __construct(CorreoPersonaService $correoPersonaService)
    {
        $this->correoPersonaService = $correoPersonaService;
 
        }


    /**
     * Crear un nuevo correo para una persona
     *
     * @param CorreoPersonaRequest $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 201 correctamente
     */
    public function create(CorreoPersonaRequest $request)
    {

        $data = $request->all();
        try {
            $correoPersona = $this->correoPersonaService->create(data: $data);
            return response()->json(data: $correoPersona, status: 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }



    /**
     * Actualizar un correo de una persona
     *
     * @param CorreoPersonaRequest $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */

    public function update(CorreoPersonaRequest $request, int $id)
    {
        $data = $request->all();
        try {
            $correoPersona = $this->correoPersonaService->update(id: $id, data: $data);
            return response()->json(data: $correoPersona, status: 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }





    /**
     * Eliminar (desactivar) un registro de CorreoPersona por ID
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 204 correctamente.
     */
    public function desactivate(int $id)
    {
        $this->correoPersonaService->desactivate($id);
        return response()->json([], 204);
    }


    /**
     * Activar un correo de una persona
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function activate(CorreoPersonaRequest $request)
    {
        $email = $request->input('email');

        try {
            $correoPersona = $this->correoPersonaService->activate(email: $email);
            return response()->json(data: $correoPersona, status: 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Obtener correos por ID de persona
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function findByPersonaId(int $id)
    {
        try {
            $correoPersona = $this->correoPersonaService->findByPersonaId($id);
            return response()->json($correoPersona,  200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }



    /**
     * Obtener personas por email
     *
     * @param string $email
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function findByEmail(string $email)
    {
        try {
            $correoPersona = $this->correoPersonaService->findByEmail($email);
            return response()->json($correoPersona,  200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Obtener correos por email parcial
     *
     * @param string $email
     * @return \Illuminate\Http\JsonResponse
     * 
     * 
     * @tested 2025-12-02
     * @status OK
     * @tester Ricardo
     * @notes Probado con Postman, retorna 200 correctamente.
     */
    public function findByEmailLike(string $email)
    {
        try {
            $correoPersona = $this->correoPersonaService->findByEmailLike($email);
            return response()->json($correoPersona,  200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
