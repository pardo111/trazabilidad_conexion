<?php

namespace App\Http\Requests\rastreo_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "MovimientosInventariosRequest",
    title: "Movimiento de Inventario",
    description: "Request para crear o actualizar un movimiento de inventario",
    required: [
        "lote_id",
        "establecimiento_origen_id",
        "establecimiento_destino_id",
        "cantidad_movida",
        "tipo_movimiento",
        "fecha_movimiento",
        "usuario_id"
    ],
    properties: [
        new OA\Property(
            property: "lote_id",
            type: "integer",
            example: 1,
            description: "ID del lote que se mueve"
        ),
        new OA\Property(
            property: "establecimiento_origen_id",
            type: "integer",
            example: 2,
            description: "ID del establecimiento de origen"
        ),
        new OA\Property(
            property: "establecimiento_destino_id",
            type: "integer",
            example: 3,
            description: "ID del establecimiento de destino, debe ser diferente al de origen"
        ),
        new OA\Property(
            property: "cantidad_movida",
            type: "number",
            format: "float",
            example: 50.5,
            description: "Cantidad de inventario que se mueve"
        ),
        new OA\Property(
            property: "tipo_movimiento",
            type: "string",
            enum: ["ENTRADA","SALIDA","TRASLADO"],
            example: "TRASLADO",
            description: "Tipo de movimiento"
        ),
        new OA\Property(
            property: "fecha_movimiento",
            type: "string",
            format: "date",
            example: "2026-01-18",
            description: "Fecha del movimiento"
        ),
        new OA\Property(
            property: "observaciones",
            type: "string",
            example: "Movimiento por ajuste de inventario",
            description: "Observaciones opcionales del movimiento"
        ),
        new OA\Property(
            property: "estado",
            type: "string",
            enum: ["pendiente","completado","cancelado"],
            example: "pendiente",
            description: "Estado del movimiento"
        ),
        new OA\Property(
            property: "usuario_id",
            type: "integer",
            example: 1,
            description: "ID del usuario que realiza el movimiento"
        ),
        new OA\Property(
            property: "fecha_llego",
            type: "string",
            format: "date",
            example: "2026-01-19",
            description: "Fecha en que el inventario llegó, debe ser igual o posterior a fecha_movimiento"
        )
    ]
)]
class MovimientosInventariosRequest extends FormRequest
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

            'establecimiento_origen_id' => [
                'required',
                'integer',
                'exists:establecimientos,id_establecimiento',
            ],

            'establecimiento_destino_id' => [
                'required',
                'integer',
                'exists:establecimientos,id_establecimiento',
                'different:establecimiento_origen_id',
            ],

            'cantidad_movida' => [
                'required',
                'numeric',
                'min:0.01',
            ],

            'tipo_movimiento' => [
                'required',
                'in:ENTRADA,SALIDA,TRASLADO',
            ],

            'fecha_movimiento' => [
                'required',
                'date',
            ],

            'observaciones' => [
                'nullable',
                'string',
            ],

            'estado' => [
                'nullable',
                'in:pendiente,completado,cancelado',
            ],

            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id_usuario',
            ],

            'fecha_llego' => [
                'nullable',
                'date',
                'after_or_equal:fecha_movimiento',
            ],
        ];
    }
}
