<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ActivatePersonaRequest",
    title: "Activar Persona Request",
    description: "Datos necesarios para activar una persona mediante DUI",
    required: ["DUI"],
    properties: [
        new OA\Property(
            property: "DUI",
            type: "string",
            minLength: 10,
            maxLength: 10,
            example: "01234567-8",
            description: "Documento Único de Identidad de la persona"
        )
    ]
)]
class ActivateReq extends FormRequest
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
            "DUI" => "string|required|max:10|min:10"
        ];
    }

    /**
     * Manejo personalizado de errores de validación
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
