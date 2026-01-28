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
        return $this->model::with(['lote.producto.categorias', 'lote.persona', 'establecimiento'])->activo()->findOrFail($id);
    }

    function getPage()
    {
        return $this->model::with(['lote', 'establecimiento'])->activo()->paginate(10);
    }

    function update(int $id, $data) {}

    function delete(int $id)
    {
        $categoria = $this->model->findOrFail($id);
        $categoria->update(['estado' => 'inactivo']);
        $categoria->save();
    }


    function getByEstablecimiento(int $id)
    {
        return  $this->model->where('establecimiento_id', $id)->paginate(10);
    }


    function getByLote(int $id)
    {
        return $this->model->where('lote_id', $id)->paginate(10);
    }

    function getByLikeCode(string $code)
    {
        return $this->model
        ->where('codigo_consulta_datos', 'like', '$' . $code . '%')
        ->paginate(10);
    }
      function getByCode(string $code)
    {
        return $this->model
        ->where('codigo_consulta_datos',   $code )
        ->paginate(10);
    }
}
