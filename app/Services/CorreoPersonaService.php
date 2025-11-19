<?php

namespace App\Services;

use App\Models\CorreoPersona;

class CorreoPersonaService
{

    private $correo_persona;
    public function __construct(CorreoPersona $correo_persona)
    {
        $this->correo_persona = $correo_persona;
    }


    public function create(array $data)
    {
        try {
            $correo_creado = $this->correo_persona::create($data);

            return [
                'data' => $correo_creado,
                'success' => true
            ];
        } catch (\Throwable $th) {
            return [
                'error' => $th->getMessage(),
                'success' => false
            ];
        }
    }
}
