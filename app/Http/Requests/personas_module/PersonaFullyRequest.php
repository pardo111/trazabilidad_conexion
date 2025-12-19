<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;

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
            "telefonos" => "array|required",
            "correos" => "array|required",
            "telefonos.*" => "string",
            "correos.*" => "email"
        ]);
    }
}
