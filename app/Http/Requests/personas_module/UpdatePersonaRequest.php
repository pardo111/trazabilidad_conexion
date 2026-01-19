<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UpdatePersonaRequest",
    title: "Actualizar Persona",
    description: "Datos permitidos para la actualización parcial de una persona (PATCH)",
    properties: [
        new OA\Property(
            property: "nombres",
            type: "string",
            maxLength: 30,
            example: "Juan Carlos",
            description: "Nombres de la persona"
        ),
        new OA\Property(
            property: "apellidos",
            type: "string",
            maxLength: 30,
            example: "Pérez Gómez",
            description: "Apellidos de la persona"
        ),
        new OA\Property(
            property: "DUI",
            type: "string",
            maxLength: 10,
            example: "01234567-8",
            description: "Documento Único de Identidad"
        ),
        new OA\Property(
            property: "direccion",
            type: "string",
            maxLength: 300,
            example: "Colonia Escalón, San Salvador",
            description: "Dirección de residencia"
        )
    ]
)]
class UpdatePersonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres'   => 'string|max:30',
            'apellidos' => 'string|max:30',
            'DUI'       => 'string|max:10',
            'direccion' => 'string|max:300',
        ];
    }

    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
