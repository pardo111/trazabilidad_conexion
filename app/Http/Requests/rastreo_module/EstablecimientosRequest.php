<?php

namespace App\Http\Requests\rastreo_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "EstablecimientosRequest",
    title: "Establecimiento",
    description: "Request para crear o actualizar un establecimiento",
    required: ["establecimiento"],
    properties: [
        new OA\Property(
            property: "establecimiento",
            type: "string",
            maxLength: 255,
            example: "Centro de Distribución San Salvador",
            description: "Nombre del establecimiento"
        )
    ]
)]
class EstablecimientosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'establecimiento' => 'required|string|max:255',
        ];
    }
}
