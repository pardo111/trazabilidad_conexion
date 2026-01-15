<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\Establecimientos;

class EstablecimientosService
{


    private Establecimientos $model;
    public function __construct(Establecimientos $model)
    {
        $this->model = $model;
    }



    function create($data)
    {
        return $this->model::create($data);
    }

    function getAll()
    {
        return $this->model->activo()->get();
    }

    function getById(int $id)
    {
        return $this->model::activo()->findOrFail($id);
    }

    function getPage()
    {
        return $this->model::activo()->paginate(10);
    }

    function update(int $id, $data)
    {
        $categoria_modificada = $this->model->findOrFail($id);
        $categoria_modificada->update($data);
    }

    function delete(int $id)
    {
        $categoria = $this->model->findOrFail($id);
        $categoria->update(['estado' => 'inactivo']);
        $categoria->save();
    }
}
