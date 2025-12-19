<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\TelefonoPersonaRequest;
use App\Http\Requests\personas_module\UpdateTelefonoPersonaRequest;
use Illuminate\Http\Request;
use App\Services\personas_module\TelefonosPersonaService;


class TelefonosPersonaController extends Controller
{
    private $service;

    public function __construct(TelefonosPersonaService $service)
    {
        $this->service = $service;
    }

    /**
     * Summary of create
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create(TelefonoPersonaRequest $request)
    {
        try {
            $data = $request->all();
            $telefonoPersona = $this->service->create($data);
            return response()->json($telefonoPersona, 201);
        } catch (\Throwable $th) {
            return response()->json([
                "success" => "error",
                "error" => $th->getMessage()
            ], 500);
        }
    }



    public function update(int $id, UpdateTelefonoPersonaRequest $request)
    {
        try {
            $data = $request->all();
            $telefono = $this->service->update($id, $data);
            return response()->json([
                "status" => "success",
                "data" => $telefono
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => "error",
                "error" => $th->getMessage()
            ]);
        }
    }


    public function delete(int $id)
    {
        try {
            $this->service->desactivate($id);
            return response()->json([], 204);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => "error",
                "error" => $th->getMessage()
            ]);
        }
    }

    public function findById(int $id)
    {
        try {
            return response()->json([
                "status" => "success",
                "data" => $this->service->findById($id)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => "error",
                "error" => "no existe el numero"
            ]);
        }
    }


    public function getPersonaByTelefono(string $telefono)
    {
        try {
            $persona = $this->service->getPersonaByTelefono($telefono);
            return response()->json([
                "status" => "success",
                "data" => $persona
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => "error",
                "error" => "no existe el numero"
            ]);
        }
    }


    public function getPersonaByTelefonoLike(string $telefono)
    {

        try {
            $persona = $this->service->getPersonaByTelefonoLike($telefono);
            return response()->json([
                "status" => "success",
                "data" => $persona
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                "status" => "error",
                "error" => "el numero no existe"
            ]);
        }
    }
}
