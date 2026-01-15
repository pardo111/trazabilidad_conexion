<?php

namespace App\Services\productos_module;

use App\Models\productos_module\Lotes;

class LotesService
{



    private Lotes $model;
    public function __construct(Lotes $model)
    {
        $this->model = $model;
    }



    function create($data)
    {
        return $this->model::create($data);
    }

    function getAll()
    {
        return $this->model->with(['persona', 'tratamientos.tratamiento', 'producto.categorias'])->activo()->get();
    }

    function getPage()
    {
        return $this->model
            ->with(['persona', 'tratamientos.tratamiento', 'producto.categorias'])->activo()
            ->paginate(10);
    }

    function getById(int $id)
    {
        return $this->model::with(['persona', 'tratamientos.tratamiento', 'producto'])->activo()->findOrFail($id);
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
