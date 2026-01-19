<?php

namespace App\Http\Requests\productos_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "ProductosRequest",
    title: "Crear / Actualizar Producto",
    description: "Datos necesarios para crear o actualizar un producto",
    required: ["producto"],
    properties: [
        new OA\Property(
            property: "producto",
            type: "string",
            maxLength: 255,
            example: "Fertilizante orgánico",
            description: "Nombre del producto"
        )
    ]
)]
class ProductosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'producto' => 'required|string|max:255'
        ];
    }
}
