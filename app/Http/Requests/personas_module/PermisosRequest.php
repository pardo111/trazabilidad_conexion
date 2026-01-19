<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "PermisosRequest",
    title: "Permisos Request",
    description: "Estructura de datos para crear, actualizar o activar permisos",
    required: ["permisos"],
    properties: [
        new OA\Property(
            property: "permisos",
            type: "string",
            example: "usuarios.create",
            description: "Nombre o identificador del permiso"
        )
    ]
)]
class PermisosRequest extends FormRequest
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
            "permisos" => "string|required"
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
