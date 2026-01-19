<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UpdateTelefonoPersonaRequest",
    title: "Actualizar Teléfono de Persona",
    description: "Request para actualizar el teléfono de una persona",
    required: ["telefono"],
    properties: [
        new OA\Property(
            property: "telefono",
            type: "string",
            example: "+50312345678",
            description: "Número de teléfono de la persona"
        )
    ]
)]
class UpdateTelefonoPersonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'telefono' => ['required', 'string', 'max:20'],
        ];
    }
}
