<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "PersonasReq",
    title: "Persona Base Request",
    description: "Datos base para la creación o actualización de una persona",
    required: ["nombres","apellidos","DUI","direccion"],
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
            example: "Pérez López",
            description: "Apellidos de la persona"
        ),
        new OA\Property(
            property: "DUI",
            type: "string",
            maxLength: 10,
            example: "1234567890",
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
class PersonasReq extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:30',
            'apellidos' => 'required|string|max:30',
            'DUI' => 'required|string|max:10',
            'direccion' => 'required|string|max:300',
        ];
    }

    /**
     * Override para evitar redirecciones en API.
     */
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
