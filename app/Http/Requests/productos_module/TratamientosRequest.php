<?php

namespace App\Http\Requests\productos_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TratamientosRequest",
    title: "Tratamiento",
    description: "Request para crear o actualizar un tratamiento",
    required: ["tratamiento","tipo"],
    properties: [
        new OA\Property(
            property: "tratamiento",
            type: "string",
            maxLength: 255,
            example: "Fertilizante NPK",
            description: "Nombre del tratamiento"
        ),
        new OA\Property(
            property: "tipo",
            type: "string",
            maxLength: 100,
            example: "Fertilizante",
            description: "Tipo de tratamiento"
        )
    ]
)]
class TratamientosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tratamiento' => 'required|string|max:255',
            'tipo'        => 'required|string|max:100'
        ];
    }
}
