<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;

class PersonasReq extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:30',
            'apellidos' => 'required|string|max:30',
            'DUI' => 'required|string|max:10',
            'direccion' => 'required|string|max:300',
            'estado' => 'required|string|in:activo,inactivo'
        ];
    }
}
