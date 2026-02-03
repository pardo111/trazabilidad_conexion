<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\Inventarios;
use Illuminate\Support\Facades\DB;

/*

*/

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


    function update(int $id, $data) {}

    function delete(int $id)
    {
        $categoria = $this->model->findOrFail($id);
        $categoria->update(['estado' => 'inactivo']);
        $categoria->save();
    }


    function getByEstablecimiento(int $id)
    {
        $inventarios =   $this->model
            ->with([
                'lote:id,producto_id',
                'lote.producto'
            ])
            ->select('lote_id', DB::raw('SUM(cantidad_actual) as stock'))
            ->where('establecimiento_id', $id)
            ->groupBy('lote_id')
            ->get();

        return $inventarios;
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
            ->where('codigo_consulta_datos',   $code)
            ->paginate(10);
    }
}
