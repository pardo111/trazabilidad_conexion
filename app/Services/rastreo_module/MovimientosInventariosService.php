<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\MovimientosInventarios;

class MovimientosInventariosService
{


    private MovimientosInventarios $model;
    public function __construct(MovimientosInventarios $model)
    {
        $this->model = $model;
    }

    // {
    // //     "lote_id": 1,
    //   "establecimiento_origen_id": 2,
    //   "establecimiento_destino_id": 3,
    //   "cantidad_movida": 50.5,
    //   "tipo_movimiento": "TRASLADO",
    //   "fecha_movimiento": "2026-01-18",
    //   "observaciones": "Movimiento por ajuste de inventario",
    //   "estado": "pendiente",
    //   "usuario_id": 1,
    //   "fecha_llego": "2026-01-19"
    // }

    function create($data)
    {
        return $this->model::create($data);
    }

    function getAll()
    {
        return $this->model
            ->get();
    }

    function getById(int $id)
    {
        return $this->model::with([
            'usuario.persona',
            'establecimientoOrigen',
            'establecimientoDestino',
            'lote.producto.categorias'
        ])->findOrFail($id);
    }

    function getPage()
    {
        return $this->model::paginate(10);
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

    function getByLikeCode(string $code)
    {
        return $this->model
            ->where('codigo_consulta_datos', 'like', '$' . $code . '%')
            ->paginate(10);
    }
    function getByCode(string $code)
    {
        return $this->model
            ->where('codigo_consulta_datos',   $code)
            ->paginate(10);
    }
}
