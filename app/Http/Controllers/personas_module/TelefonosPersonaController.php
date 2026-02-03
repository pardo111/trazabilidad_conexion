<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\TelefonoPersonaRequest;
use App\Http\Requests\personas_module\UpdateTelefonoPersonaRequest;
use Illuminate\Http\Request;
use App\Services\personas_module\TelefonosPersonaService;
use OpenApi\Attributes as OA;

class TelefonosPersonaController extends Controller
{
    private $service;

    public function __construct(TelefonosPersonaService $service)
    {
        $this->service = $service;
    }

    #[OA\Post(
        path: "/api/v1/telefonos-persona",
        summary: "Crear teléfono para persona",
        description: "Registra un número telefónico asociado a una persona",
        tags: ["Teléfonos Persona"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["persona_id","telefono"],
                properties: [
                    new OA\Property(property: "persona_id", type: "integer", example: 1),
                    new OA\Property(property: "telefono", type: "string", example: "78945612"),
                    new OA\Property(property: "principal", type: "boolean", example: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Teléfono creado correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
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

    #[OA\Patch(
        path: "/api/v1/telefonos-persona/{id}",
        summary: "Actualizar teléfono",
        description: "Actualiza un número telefónico por su ID",
        tags: ["Teléfonos Persona"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "telefono", type: "string", example: "78945613"),
                    new OA\Property(property: "principal", type: "boolean", example: false)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Teléfono actualizado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/v1/telefonos-persona/{id}",
        summary: "Eliminar teléfono",
        description: "Desactiva un número telefónico",
        tags: ["Teléfonos Persona"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Teléfono eliminado"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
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

    #[OA\Get(
        path: "/api/v1/telefonos-persona/{id}",
        summary: "Obtener teléfono por ID",
        description: "Obtiene un registro de teléfono por su ID",
        tags: ["Teléfonos Persona"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Teléfono encontrado"),
            new OA\Response(response: 404, description: "Teléfono no encontrado")
        ]
    )]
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

    #[OA\Get(
        path: "/api/v1/telefonos-persona/exacto/{telefono}",
        summary: "Buscar persona por teléfono exacto",
        description: "Obtiene la persona asociada a un número telefónico exacto",
        tags: ["Teléfonos Persona"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "telefono", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Persona encontrada"),
            new OA\Response(response: 404, description: "Número no encontrado")
        ]
    )]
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

    #[OA\Get(
        path: "/api/v1/telefonos-persona/parcial/{telefono}",
        summary: "Buscar persona por teléfono parcial",
        description: "Obtiene personas cuyo teléfono coincida parcialmente",
        tags: ["Teléfonos Persona"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "telefono", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Resultados encontrados"),
            new OA\Response(response: 404, description: "No hay coincidencias")
        ]
    )]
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
