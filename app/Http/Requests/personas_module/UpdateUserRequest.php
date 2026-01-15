<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;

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
            'persona.nombres' => 'required|string',
            'persona.apellidos' => 'required|string',
            'persona.DUI' => 'required|string',
            'persona.direccion' => 'nullable|string',

            'persona.telefonos' => 'nullable|array',
            'persona.telefonos.*.telefono' => 'required|string',
            'persona.telefonos.*.pais' => 'required|string',

            'user.email' => 'required|email',
        ];
    }
}
