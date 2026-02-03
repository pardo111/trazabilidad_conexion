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
        path: "/api/v1/correos_persona",
        summary: "Crear correo de persona",
        description: "Registra un nuevo correo electrónico asociado a una persona.",
        tags: ["Correos de Persona"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/CorreoPersonaRequest")
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Correo creado correctamente",
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: "id", type: "integer", example: 10),
                        new OA\Property(property: "email", type: "string", example: "correo@ejemplo.com"),
                        new OA\Property(property: "estado", type: "string", example: "activo")
                    ]
                )
            ),
            new OA\Response(response: 400, description: "Error en la creación del correo")
        ]
    )]
    public function create(CorreoPersonaRequest $request)
    {
        $data = $request->all();

        try {
            $correoPersona = $this->correoPersonaService->create(data: $data);
            return response()->json($correoPersona, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Patch(
        path: "/api/v1/correos_persona/{id}",
        summary: "Actualizar correo de persona",
        description: "Actualiza los datos de un correo electrónico asociado a una persona.",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID del correo",
                schema: new OA\Schema(type: "integer", example: 5)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: "#/components/schemas/CorreoPersonaRequest")
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Correo actualizado correctamente"
            ),
            new OA\Response(response: 400, description: "Error al actualizar el correo")
        ]
    )]
    public function update(CorreoPersonaRequest $request, int $id)
    {
        $data = $request->all();

        try {
            $correoPersona = $this->correoPersonaService->update(id: $id, data: $data);
            return response()->json($correoPersona, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Delete(
        path: "/api/v1/correos_persona/{id}",
        summary: "Desactivar correo",
        description: "Desactiva (soft delete) un correo electrónico.",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID del correo",
                schema: new OA\Schema(type: "integer", example: 5)
            )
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
        path: "/api/v1/correos_persona/activate",
        summary: "Activar correo",
        description: "Activa un correo electrónico previamente desactivado.",
        tags: ["Correos de Persona"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email"],
                properties: [
                    new OA\Property(
                        property: "email",
                        type: "string",
                        format: "email",
                        example: "correo@ejemplo.com"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Correo activado correctamente"
            ),
            new OA\Response(response: 400, description: "Error al activar el correo")
        ]
    )]
    public function activate(CorreoPersonaRequest $request)
    {
        $email = $request->input('email');

        try {
            $correoPersona = $this->correoPersonaService->activate(email: $email);
            return response()->json($correoPersona, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Get(
        path: "/api/v1/correos_persona/exacto/{email}",
        summary: "Buscar correo exacto",
        description: "Busca un correo electrónico por coincidencia exacta.",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(
                name: "email",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", example: "correo@ejemplo.com")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Correo encontrado")
        ]
    )]
    public function findByEmail(string $email)
    {
        try {
            return response()->json(
                $this->correoPersonaService->findByEmail($email),
                200
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    #[OA\Get(
        path: "/api/v1/correos_persona/parcial/{email}",
        summary: "Buscar correos por coincidencia parcial",
        description: "Busca correos electrónicos que coincidan parcialmente con el valor enviado.",
        tags: ["Correos de Persona"],
        parameters: [
            new OA\Parameter(
                name: "email",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "string", example: "@gmail.com")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Listado de correos encontrados")
        ]
    )]
    public function findByEmailLike(string $email)
    {
        try {
            return response()->json(
                $this->correoPersonaService->findByEmailLike($email),
                200
            );
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
