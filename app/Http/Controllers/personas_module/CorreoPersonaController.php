<?php

namespace App\Http\Controllers\personas_module;

use App\Http\Controllers\Controller;
use App\Http\Requests\personas_module\CorreoPersonaRequest;
use App\Services\personas_module\CorreoPersonaService;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: "Correos de Persona",
    description: "Gestión de correos electrónicos asociados a personas"
)]
class CorreoPersonaController extends Controller
{
    private CorreoPersonaService $correoPersonaService;

    public function __construct(CorreoPersonaService $correoPersonaService)
    {
        $this->correoPersonaService = $correoPersonaService;
    }

    #[OA\Post(
        path: "/api/correos-persona",
        summary: "Crear correo de persona",
        tags: ["Correos de Persona"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/CorreoPersonaRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 201, description: "Correo creado correctamente"),
            new OA\Response(response: 400, description: "Error en la creación del correo")
        ]
    )]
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

    #[OA\Patch(
        path: "/api/correos-persona/{id}",
        summary: "Actualizar correo de persona",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(ref: "#/components/schemas/CorreoPersonaRequest")
            ]
        ),
        responses: [
            new OA\Response(response: 200, description: "Correo actualizado correctamente"),
            new OA\Response(response: 400, description: "Error al actualizar el correo")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/correos-persona/{id}",
        summary: "Desactivar correo",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 204, description: "Correo desactivado correctamente")
        ]
    )]
    public function desactivate(int $id)
    {
        $this->correoPersonaService->desactivate($id);
        return response()->json([], 204);
    }

    #[OA\Post(
        path: "/api/correos-persona/activate",
        summary: "Activar correo",
        tags: ["Correos de Persona"],
        requestBody: new OA\RequestBody(
            required: true,
            content: [
                new OA\JsonContent(
                    required: ["email"],
                    properties: [
                        new OA\Property(property: "email", type: "string", format: "email", example: "correo@ejemplo.com")
                    ]
                )
            ]
        ),
        responses: [
            new OA\Response(response: 200, description: "Correo activado correctamente"),
            new OA\Response(response: 400, description: "Error al activar el correo")
        ]
    )]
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

    #[OA\Get(
        path: "/api/correos-persona/persona/{id}",
        summary: "Correos por persona",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Listado de correos")
        ]
    )]
    public function findByPersonaId(int $id)
    {
        try {
            $correoPersona = $this->correoPersonaService->findByPersonaId($id);
            return response()->json($correoPersona, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Get(
        path: "/api/correos-persona/email/{email}",
        summary: "Buscar por email",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(name: "email", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Correo encontrado")
        ]
    )]
    public function findByEmail(string $email)
    {
        try {
            $correoPersona = $this->correoPersonaService->findByEmail($email);
            return response()->json($correoPersona, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Get(
        path: "/api/correos-persona/email-like/{email}",
        summary: "Buscar por email parcial",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(name: "email", in: "path", required: true, schema: new OA\Schema(type: "string"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Listado de correos encontrados")
        ]
    )]
    public function findByEmailLike(string $email)
    {
        try {
            $correoPersona = $this->correoPersonaService->findByEmailLike($email);
            return response()->json($correoPersona, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
