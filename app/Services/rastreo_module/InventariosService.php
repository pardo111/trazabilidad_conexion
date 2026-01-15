<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\Inventarios;

class InventariosService
{


    private Inventarios $model;
    public function __construct(Inventarios $model)
    {
        $this->model = $model;
    }



    function create($data)
    {
        return $this->model::create($data);
    }

    function getAll()
    {
        return $this->model->with(['lote', 'establecimiento'])->activo()->get();
    }

    function getById(int $id)
    {
        return $this->model::with(['lote.producto.categorias','lote.persona', 'establecimiento'])->activo()->findOrFail($id);
    }

    function getPage()
    {
        return $this->model::with(['lote', 'establecimiento'])->activo()->paginate(10);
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
