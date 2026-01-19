<?php

namespace App\Http\Requests\productos_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "TratamientosLotesRequest",
    title: "Asignar tratamientos a un lote",
    description: "Datos necesarios para crear o actualizar los tratamientos de un lote",
    required: ["id_lote", "tratamientos"],
    properties: [
        new OA\Property(
            property: "id_lote",
            type: "integer",
            example: 1,
            description: "ID del lote al que se le asignan los tratamientos"
        ),
        new OA\Property(
            property: "tratamientos",
            type: "array",
            description: "Lista de tratamientos a aplicar",
            items: new OA\Items(
                type: "object",
                required: ["tratamiento_id", "fecha_aplicacion", "cantidad_aplicada", "unidad_medida"],
                properties: [
                    new OA\Property(
                        property: "tratamiento_id",
                        type: "integer",
                        example: 3,
                        description: "ID del tratamiento"
                    ),
                    new OA\Property(
                        property: "fecha_aplicacion",
                        type: "string",
                        format: "date",
                        example: "2026-01-20",
                        description: "Fecha de aplicación del tratamiento"
                    ),
                    new OA\Property(
                        property: "cantidad_aplicada",
                        type: "number",
                        format: "float",
                        example: 2.5,
                        description: "Cantidad aplicada del tratamiento"
                    ),
                    new OA\Property(
                        property: "unidad_medida",
                        type: "string",
                        enum: ["kilogramos","litros","libras"],
                        example: "litros",
                        description: "Unidad de medida de la cantidad aplicada"
                    ),
                ]
            )
        )
    ]
)]
class TratamientosLotesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_lote' => ['required', 'integer', 'exists:lotes,id_lote'],
            'tratamientos' => ['required', 'array', 'min:1'],
            'tratamientos.*.tratamiento_id' => ['required', 'integer', 'exists:tratamientos,id_tratamiento'],
            'tratamientos.*.fecha_aplicacion' => ['required', 'date'],
            'tratamientos.*.cantidad_aplicada' => ['required', 'numeric', 'min:0'],
            'tratamientos.*.unidad_medida' => ['required', 'in:kilogramos,litros,libras'],
        ];
    }
}
