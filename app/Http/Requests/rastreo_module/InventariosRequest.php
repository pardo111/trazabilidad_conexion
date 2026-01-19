<?php

namespace App\Http\Requests\rastreo_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "InventariosRequest",
    title: "Inventario",
    description: "Request para crear o actualizar un inventario",
    required: ["lote_id","unidad_medida","establecimiento_id","cantidad_actual","cantidad_minima","cantidad_maxima"],
    properties: [
        new OA\Property(
            property: "lote_id",
            type: "integer",
            example: 1,
            description: "ID del lote al que pertenece el inventario"
        ),
        new OA\Property(
            property: "unidad_medida",
            type: "string",
            enum: ["kilogramos","litros","libras"],
            example: "kilogramos",
            description: "Unidad de medida del inventario"
        ),
        new OA\Property(
            property: "establecimiento_id",
            type: "integer",
            example: 2,
            description: "ID del establecimiento donde se encuentra el inventario"
        ),
        new OA\Property(
            property: "cantidad_actual",
            type: "number",
            format: "float",
            example: 100.5,
            description: "Cantidad actual en inventario"
        ),
        new OA\Property(
            property: "cantidad_minima",
            type: "number",
            format: "float",
            example: 50,
            description: "Cantidad mínima permitida en inventario"
        ),
        new OA\Property(
            property: "cantidad_maxima",
            type: "number",
            format: "float",
            example: 200,
            description: "Cantidad máxima permitida en inventario"
        ),
        new OA\Property(
            property: "estado",
            type: "string",
            enum: ["activo","inactivo"],
            example: "activo",
            description: "Estado del inventario"
        )
    ]
)]
class InventariosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lote_id' => [
                'required',
                'integer',
                'exists:lotes,id_lote',
            ],

            'unidad_medida' => [
                'required',
                'in:kilogramos,litros,libras',
            ],

            'establecimiento_id' => [
                'required',
                'integer',
                'exists:establecimientos,id_establecimiento',
            ],

            'cantidad_actual' => [
                'required',
                'numeric',
                'min:0',
            ],

            'cantidad_minima' => [
                'required',
                'numeric',
                'min:0',
                'lte:cantidad_actual',
            ],

            'cantidad_maxima' => [
                'required',
                'numeric',
                'gte:cantidad_actual',
            ],

            'estado' => [
                'nullable',
                'in:activo,inactivo',
            ],
        ];
    }
}
