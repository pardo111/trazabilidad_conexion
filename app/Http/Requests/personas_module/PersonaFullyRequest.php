<?php

namespace App\Http\Requests\personas_module;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "PersonaFullyRequest",
    title: "Persona Fully Request",
    description: "Request para crear una persona con correos y teléfonos asociados",
    required: ["telefonos","correos"],
    properties: [
        new OA\Property(
            property: "telefonos",
            type: "string",
            example: "77778888",
            description: "Teléfono principal de la persona"
        ),
        new OA\Property(
            property: "correos",
            type: "array",
            description: "Listado de correos electrónicos asociados a la persona",
            items: new OA\Items(
                type: "string",
                format: "email",
                example: "correo@ejemplo.com"
            )
        )
    ]
)]
class PersonaFullyRequest extends PersonasReq
{
    public function prepareForValidation()
    {
        if ($this->has('email') && is_array($this->email)) {
            $this->merge([
                'email' => array_map(fn($t) => ['email' => $t], $this->email)
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            "telefonos" => "email|required",
            "correos" => "array|required",
            "telefonos.*" => "string",
            "correos.*" => "email"
        ]);
    }
}
