<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CorreoPersonaRequest",
    title: "Correo Persona Request",
    description: "Datos necesarios para registrar o actualizar el correo electrónico de una persona",
    required: ["email"],
    properties: [
        new OA\Property(
            property: "email",
            type: "string",
            format: "email",
            example: "persona@correo.com",
            description: "Correo electrónico de la persona"
        ),
        new OA\Property(
            property: "id_persona",
            type: "integer",
            example: 12,
            nullable: true,
            description: "ID de la persona asociada al correo"
        )
    ]
)]
class CorreoPersonaRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            "email" => "email|required",
            "id_persona" => "int"
        ];
    }
}
