<?php

namespace App\Http\Requests\productos_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "LoteRequest",
    title: "Crear / Actualizar Lote",
    description: "Datos necesarios para crear o actualizar un lote de producción",
    required: ["unidad_medida", "cantidad", "fecha_siembra", "producto_id", "persona_id"],
    properties: [
        new OA\Property(
            property: "unidad_medida",
            type: "string",
            maxLength: 50,
            example: "kg"
        ),
        new OA\Property(
            property: "cantidad",
            type: "number",
            format: "float",
            example: 1500
        ),
        new OA\Property(
            property: "fecha_siembra",
            type: "string",
            format: "date",
            example: "2025-01-15"
        ),
        new OA\Property(
            property: "fecha_cosecha",
            type: "string",
            format: "date",
            nullable: true,
            example: "2025-04-20"
        ),
        new OA\Property(
            property: "producto_id",
            type: "integer",
            example: 3,
            description: "ID del producto asociado al lote"
        ),
        new OA\Property(
            property: "persona_id",
            type: "integer",
            example: 12,
            description: "ID de la persona responsable del lote"
        )
    ]
)]
class LoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'unidad_medida'  => ['required', 'string', 'max:50'],
            'cantidad'       => ['required', 'numeric'],
            'fecha_siembra'  => ['required', 'date'],
            'fecha_cosecha'  => ['nullable', 'date'],
            'producto_id'    => ['required', 'integer', 'exists:productos,id_producto'],
            'persona_id'     => ['required', 'integer', 'exists:personas,id_persona'],
        ];
    }
}
