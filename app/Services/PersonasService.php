<?php

namespace App\Services;

use App\Models\Personas;

class PersonasService
{

    protected $model;
    public function __construct(Personas $model)
    {
        $this->model = $model;
    }


    public function create(array $data)
    {
        try {
            $persona_creada =  $this->model::create($data);
            return $persona_creada;
        } catch (\Throwable $th) {
            return ['error' => $th->getMessage()];
        }
    }
}
