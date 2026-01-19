<?php

namespace App\Http\Requests\productos_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CategoriaRequest",
    title: "Crear / Actualizar Categoría",
    description: "Datos necesarios para crear o actualizar una categoría de productos",
    required: ["categoria"],
    properties: [
        new OA\Property(
            property: "categoria",
            type: "string",
            maxLength: 255,
            example: "Fertilizantes"
        )
    ]
)]
class CategoriaRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            "categoria" => "required|string|max:255",
        ];
    }
}
