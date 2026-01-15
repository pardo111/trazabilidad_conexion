<?php

namespace App\Services\Productos_module;

use App\Models\productos_module\Categorias;

class CategoriasService
{

    private Categorias $model;
    public function __construct(Categorias $model)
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

    function update(int $id, $data)
    {
        $categoria_modificada = $this->model->findOrFail($id);
        $categoria_modificada->update($data);
    }

    function delete(int $id)
    {
        $categoria = $this->model->findOrFail($id);
        $categoria->update(['estado'=> 'inactivo']) ;
        $categoria->save();
    }
}
