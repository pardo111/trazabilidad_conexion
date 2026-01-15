<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\registroInventario;

class RegistroInventarios
{


    private registroInventario  $model;
    public function __construct(registroInventario $model)
    {
        $this->model = $model;
    }


    function getAll()
    {
        return $this->model->all();
    }

    function getPage()
    {
        return $this->model::with(['inventario', 'usuario.persona'])->paginate(10);
    }
}
