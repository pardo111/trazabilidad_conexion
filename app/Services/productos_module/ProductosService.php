<?php

namespace App\Services\productos_module;

use App\Models\productos_module\Productos;
use Illuminate\Support\Facades\DB;

class ProductosService
{

    private Productos $model;

    public function __construct(Productos $model)
    {
        $this->model = $model;
    }
    function create($data)
    {
        return DB::transaction(function () use ($data) {

            $data_producto = [
                'producto'    => $data['producto'],
                'descripcion' => $data['descripcion'],
            ];

            $producto_nuevo = $this->model::create($data_producto);

            $producto_nuevo->categorias()->attach($data['categorias']);

            return $producto_nuevo;
        });
    }


    function getAll()
    {
        return $this->model->activo()->with(['categorias'])->get();
    }


    function getPage()
    {
        return $this->model->activo()->with(['categorias'])->paginate(10);
    }
    function getById(int $id)
    {
        $producto = $this->model
            ->with('categorias')
            ->activo()
            ->where('id', $id)
            ->firstOrFail();
        // dd($producto->categorias->toArray());
        return $producto;
    }

    function update(int $id, $data)
    {
        DB::transaction(function () use ($id, $data) {
            $data_producto = [
                'producto'    => $data['producto'],
                'descripcion' => $data['descripcion'],
            ];
            $producto_modificada = $this->model->findOrFail($id);
            $producto_modificada->categorias()->syncWithoutDetaching($data['categorias']);
            $producto_modificada->update($data_producto);
        });
    }

    function delete(int $id)
    {
        $producto = $this->model->findOrFail($id);
        $producto->update([
            'estado' => 'inactivo'
        ]);
        $producto->save();
    }
}
