<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "UpdateUserRequest",
    title: "Actualizar usuario y persona",
    description: "Datos para actualizar información del usuario y su persona asociada",
    properties: [
        new OA\Property(
            property: "persona",
            type: "object",
            required: ["nombres", "apellidos", "DUI"],
            properties: [
                new OA\Property(
                    property: "nombres",
                    type: "string",
                    example: "Juan Carlos"
                ),
                new OA\Property(
                    property: "apellidos",
                    type: "string",
                    example: "Pérez López"
                ),
                new OA\Property(
                    property: "DUI",
                    type: "string",
                    example: "01234567-8"
                ),
                new OA\Property(
                    property: "direccion",
                    type: "string",
                    nullable: true,
                    example: "Colonia Escalón, San Salvador"
                ),
                new OA\Property(
                    property: "telefonos",
                    type: "array",
                    nullable: true,
                    items: new OA\Items(
                        type: "object",
                        required: ["telefono", "pais"],
                        properties: [
                            new OA\Property(
                                property: "telefono",
                                type: "string",
                                example: "71234567"
                            ),
                            new OA\Property(
                                property: "pais",
                                type: "string",
                                example: "SV"
                            )
                        ]
                    )
                )
            ]
        ),
        new OA\Property(
            property: "user",
            type: "object",
            required: ["email"],
            properties: [
                new OA\Property(
                    property: "email",
                    type: "string",
                    format: "email",
                    example: "usuario@email.com"
                )
            ]
        )
    ]
)]
class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'persona' => [
                'nombres'   => $this->nombres,
                'apellidos' => $this->apellidos,
                'DUI'       => $this->DUI,
                'direccion' => $this->direccion,
                'telefonos' => $this->telefonos,
            ],
            'user' => [
                'email' => $this->email,
            ],
        ]);
    }

    public function rules(): array
    {
        return [
            'persona.nombres'   => 'required|string',
            'persona.apellidos' => 'required|string',
            'persona.DUI'       => 'required|string',
            'persona.direccion' => 'nullable|string',

            'persona.telefonos'            => 'nullable|array',
            'persona.telefonos.*.telefono' => 'required|string',
            'persona.telefonos.*.pais'     => 'required|string',

            'user.email' => 'required|email',
        ];
    }
}
