<?php

namespace App\Http\Requests\personas_module;

use Exception;
use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CrearUsuarioRequest",
    title: "Crear Usuario Request",
    description: "Estructura de datos necesaria para crear un usuario completo con persona, teléfonos y permisos",
    required: ["nombres","apellidos","DUI","direccion","email","telefonos","permisos"],
    properties: [
        new OA\Property(
            property: "nombres",
            type: "string",
            minLength: 10,
            maxLength: 30,
            example: "Ricardo Antonio",
            description: "Nombres de la persona"
        ),
        new OA\Property(
            property: "apellidos",
            type: "string",
            minLength: 10,
            maxLength: 30,
            example: "Presentacion Lopez",
            description: "Apellidos de la persona"
        ),
        new OA\Property(
            property: "DUI",
            type: "string",
            minLength: 10,
            maxLength: 10,
            example: "0123456789",
            description: "Documento Único de Identidad"
        ),
        new OA\Property(
            property: "direccion",
            type: "string",
            maxLength: 300,
            example: "Colonia Centro, San Salvador",
            description: "Dirección de residencia"
        ),
        new OA\Property(
            property: "email",
            type: "string",
            format: "email",
            example: "usuario@correo.com",
            description: "Correo electrónico del usuario"
        ),
        new OA\Property(
            property: "telefonos",
            type: "array",
            minItems: 1,
            description: "Listado de teléfonos asociados a la persona",
            items: new OA\Items(
                type: "string",
                example: "78945612"
            )
        ),
        new OA\Property(
            property: "permisos",
            type: "integer",
            example: 1,
            description: "ID del permiso asignado al usuario"
        ),
          new OA\Property(
            property: "id_municipio",
            type: "integer",
            example: 1,
            description: "ID del municipio en el que reside"
        )
    ]
)]
class CrearUsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(  ): array
    {
        return [
            'municipio_id'=>'int|required',
            'nombres'     => 'required|string|min:10|max:30',
            'apellidos'   => 'required|string|min:10|max:30',
            'DUI'         => 'required|string|size:10',
            'direccion'   => 'required|string|max:300',
            'email'       => 'required|email',
            'telefonos'   => 'array',
            'telefonos.*' => 'required|string',
            'permisos'    => 'required|integer',
            'id_municipio'=>'required|integer'
        ];
    }

    protected function invalidJson($request, Exception $exception)
    {
        return response()->json([
            'message' => 'Error de validación',
            'errors' => $exception->getMessage(),
        ], 422);
    }
}
