<?php

namespace App\Http\Requests\personas_module;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class PersonasReq extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombres' => 'required|string|max:30',
            'apellidos' => 'required|string|max:30',
            'DUI' => 'required|string|max:10',
            'direccion' => 'required|string|max:300',
        ];
    }

    /**
     * Override para evitar redirecciones en API.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}
