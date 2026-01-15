<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Services\personas_module\PersonasService;
use App\Http\Requests\personas_module\CrearUsuarioRequest;
use App\Http\Requests\personas_module\UpdatePersonaRequest;
use App\Services\personas_module\TelefonosPersonaService;
use App\Services\personas_module\UserService;
use Illuminate\Http\Request;
use Throwable;

class UserController extends Controller
{

    private UserService $userService;
    private PersonasService $personasService;
    private TelefonosPersonaService $telefonos_persona_service;
    protected $perPageDefault = 10;
    public function __construct(
        UserService  $userService,
        PersonasService $personasService
    ) {
        $this->userService = $userService;
        $this->personasService = $personasService;
    }

    public function getUserPage()
    {
        try {
            $users = $this->userService->getUserPage(5);
            return response()->json($users, 200);
        } catch (Throwable $th) {
            return response()->json(["error" => $th], 500);
        }
    }


    public function create(CrearUsuarioRequest $request)
    {
        try {
            $data = $request->all();
            // dd($request->all());
            $nuevo_usuario = $this->personasService->createFully($data);
            return response()->json($nuevo_usuario, 201);
        } catch (\Throwable $th) {
            return response()->json($th->getMessage(), 500);
        }
    }


    public function getById(int $id)
    {

        $user = $this->userService->getById($id);
        // if($user){
        //     return response()->json([
        //         'message'=>'usuario no encontrado'
        //     ],404 );
        // }
        return response()->json($user, 200);
    }

    public function update(int $id, UpdatePersonaRequest $request)
    {
        try {
            $data = $request->validated();
            $llaves  = array_flip(['nombres','apellidos','DUI','direccion']);
            $persona_data = array_intersect_key($data, $llaves);
            $this->personasService->update($id, $persona_data);
            return response()->noContent(); // 204 correcto}
        } catch (Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500); // 204 correcto}

        }
    }
}
