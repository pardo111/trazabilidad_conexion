<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TelefonoPersonaRequest",
    title: "Registrar teléfono de persona",
    description: "Datos necesarios para asociar un teléfono a una persona",
    properties: [
        new OA\Property(
            property: "telefono",
            type: "string",
            example: "+50371234567",
            description: "Número de teléfono de la persona"
        ),
        new OA\Property(
            property: "id_persona",
            type: "integer",
            minimum: 1,
            example: 5,
            description: "ID de la persona a la que pertenece el teléfono"
        ),
        new OA\Property(
            property: "pais",
            type: "string",
            example: "SV",
            description: "Código o nombre del país del teléfono"
        )
    ]
)]
class TelefonoPersonaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "telefono"   => "string|required",
            "id_persona" => "int|required|min:1",
            "pais"       => "string|required"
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
