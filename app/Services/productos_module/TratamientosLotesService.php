<?php

namespace App\Services\productos_module;

use App\Models\productos_module\TratamientosLotes;

class TratamientosLotesService
{

    private TratamientosLotes $model;

    public function __construct(TratamientosLotes $model)
    {
        $this->model = $model;
    }

    public function create(int $lote_id, array $tratamientos)
    {
        $registros = [];

        foreach ($tratamientos as $data) {
            $registros[] = [
                'tratamiento_id' => $data["tratamiento_id"],
                'lote_id' => $lote_id,
                'fecha_aplicacion' => $data["fecha_aplicacion"],
                'cantidad_aplicada' => $data["cantidad_aplicada"],
                'unidad_medida' => $data["unidad_medida"],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $this->model->insert($registros);
    }

    public function update(int $id,  array $tratamientos)
    {
        $registro  = $this->model::findOrFail($id);

        $registro->update([
            'cantidad_aplicada' => $tratamientos['cantidad_aplicada'],
            'fecha_aplicacion' => $tratamientos['fecha_aplicacion'],
            'unidad_medida'    => $tratamientos['unidad_medida'],
        ]);
    }

    public function delete(int $id)
    {
        $this->model
            ->where('id', $id)
            ->update([
                'estado' => 'inactivo'
            ]);
    }

    public function getAllLote(int $lote_id)
    {
        return $this->model
            ->where('lote_id', $lote_id)
            ->where('estado', 'activo')
            ->get();
    }
}
