<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Requests\personas_module\PersonasReq;
use App\Services\personas_module\PersonasService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\ActivateReq;
use App\Http\Requests\personas_module\UpdatePersonaRequest;
use App\Models\personas_module\Personas;
use OpenApi\Attributes as OA;

/**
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

    #[OA\Post(
        path: "/api/personas",
        summary: "Crear persona",
        description: "Crea un nuevo registro de persona",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/PersonasReq")
        ),
        responses: [
            new OA\Response(response: 201, description: "Persona creada correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function create(PersonasReq $request)
    {
        try {
            $data = $request->validated();
            $persona = $this->service->create($data);
            return response()->json(['data' => $persona], 201);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Patch(
        path: "/api/personas/{id}",
        summary: "Actualizar persona",
        description: "Actualiza los datos de una persona por ID",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/UpdatePersonaRequest")
        ),
        responses: [
            new OA\Response(response: 200, description: "Persona actualizada"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function update(int $id, UpdatePersonaRequest $request)
    {
        try {
            $data = $request->all();
            $persona = $this->service->update($id, $data);
            return response()->json(['data' => $persona], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/personas/{id}",
        summary: "Obtener persona por ID",
        description: "Obtiene la información de una persona por su ID",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Persona encontrada"),
            new OA\Response(response: 404, description: "Persona no encontrada")
        ]
    )]
    public function getPersonaById(int $id)
    {
        try {
            $persona = $this->service->getPersonaById($id);
            return response()->json(['data' => $persona], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => "persona no hallada"], 500);
        }
    }

    #[OA\Delete(
        path: "/api/personas/{id}",
        summary: "Desactivar persona",
        description: "Desactiva (soft delete) una persona por ID",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Persona desactivada"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function desactivate(int $id)
    {
        try {
            $this->service->desactivate($id);
            return response()->json([], 204);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Post(
        path: "/api/personas/activate",
        summary: "Activar persona",
        description: "Activa una persona desactivada usando DUI",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["DUI"],
                properties: [
                    new OA\Property(property: "DUI", type: "string", example: "01234567-8")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Persona activada"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function activate(ActivateReq $request)
    {
        try {
            $DUI = $request->input('DUI');
            $persona = $this->service->activate($DUI);
            return response()->json(['data' => $persona], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Get(
        path: "/api/personas",
        summary: "Obtener todas las personas",
        description: "Obtiene el listado completo de personas",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        responses: [
            new OA\Response(response: 200, description: "Listado obtenido"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function getAllPersonas()
    {
        try {
            $personas = $this->service->getAllPersonas();
            return response()->json(['data' => $personas], 200);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }

    #[OA\Post(
        path: "/api/personas/fully",
        summary: "Crear persona completa",
        description: "Crea persona con relaciones completas (usuario, correos, teléfonos, etc.)",
        tags: ["Personas"],
        security: [["bearerAuth" => []]],
        requestBody: new OA\RequestBody(required: true),
        responses: [
            new OA\Response(response: 201, description: "Persona creada correctamente"),
            new OA\Response(response: 500, description: "Error interno")
        ]
    )]
    public function createFully(Request $request)
    {
        try {
            $data = $request->all();
            $persona = $this->service->createFully($data);
            return response()->json(['data' => $persona], 201);
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
    }
}
