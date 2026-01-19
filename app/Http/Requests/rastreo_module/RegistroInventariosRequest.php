<?php

namespace App\Http\Requests\rastreo_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "RegistroInventariosRequest",
    title: "Registro de Inventario",
    description: "Request para registrar un cambio de inventario",
    required: [
        "inventario_id",
        "cantidad_anterior",
        "cantidad_nueva",
        "tipo_cambio",
        "usuario_id"
    ],
    properties: [
        new OA\Property(
            property: "inventario_id",
            type: "integer",
            example: 1,
            description: "ID del inventario al que se le hace el registro"
        ),
        new OA\Property(
            property: "cantidad_anterior",
            type: "number",
            format: "float",
            example: 50,
            description: "Cantidad previa en el inventario"
        ),
        new OA\Property(
            property: "cantidad_nueva",
            type: "number",
            format: "float",
            example: 60,
            description: "Nueva cantidad en el inventario"
        ),
        new OA\Property(
            property: "tipo_cambio",
            type: "string",
            enum: ["entrada","salida","ajuste"],
            example: "entrada",
            description: "Tipo de cambio realizado"
        ),
        new OA\Property(
            property: "usuario_id",
            type: "integer",
            example: 1,
            description: "ID del usuario que realiza el registro"
        )
    ]
)]
class RegistroInventariosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permite la validación en la API
    }

    public function rules(): array
    {
        return [
            'inventario_id' => [
                'required',
                'integer',
                'exists:inventarios,id_inventario',
            ],

            'cantidad_anterior' => [
                'required',
                'numeric',
                'min:0',
            ],

            'cantidad_nueva' => [
                'required',
                'numeric',
                'min:0',
            ],

            'tipo_cambio' => [
                'required',
                'in:entrada,salida,ajuste',
            ],

            'usuario_id' => [
                'required',
                'integer',
                'exists:usuarios,id_usuario',
            ],
        ];
    }
}
