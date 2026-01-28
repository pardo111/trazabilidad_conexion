<?php

namespace App\Services\productos_module;

use App\Models\productos_module\Lotes;
use Carbon\Carbon;

class LotesService
{



    private Lotes $model;
    public function __construct(Lotes $model)
    {
        $this->model = $model;
    }



    function create($data)
    {
        $codigo = substr(bin2hex(random_bytes(8)), 0, 16);
        $data['codigo_consulta_datos'] = $codigo;
        $lote = $this->model::create($data);
        return $lote;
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

    function getByCategoriaInt(int $id)
    {
        return $this->model
            ->with(['producto.categorias'])
            ->whereHas('producto.categorias', function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->paginate(10);
    }
    function getByCategoriaStr(string $categoria)
    {
        return $this->model
            ->with(['producto.categorias'])
            ->whereHas('producto.categorias', function ($query) use ($categoria) {
                $query->where('categoria', $categoria);
            })
            ->paginate(10);
    }

    function getByProductoInt(int $id)
    {
        return $this->model
            ->with(['producto.categorias'])
            ->whereHas('producto', function ($query) use ($id) {
                $query->where('id', $id);
            })
            ->paginate(10);
    }
    function getByProductoStr(string $producto)
    {
        return $this->model
            ->with(['producto.categorias'])
            ->whereHas('producto', function ($query) use ($producto) {
                $query->where('producto', $producto);
            })
            ->paginate(10);
    }

    function getByPersona(int $id)
    {
        return $this->model
            ->with(['persona', 'producto', 'producto.categorias'])
            ->where('persona_id', $id)
            ->paginate(10);
    }

    function getOnRangeSiembra(Carbon $desde, ?Carbon $hasta)
    {
        $hasta ??= now();
        return $this->model
            ->with(['persona', 'producto', 'producto.categorias'])
            ->whereBetween('fecha_siembra', [$desde, $hasta])
            ->paginate(10);
    }

    function getOnRangeCosecha(Carbon $desde, ?Carbon $hasta)
    {
        $hasta ??= now();
        return $this->model
            ->with(['persona', 'producto', 'producto.categorias'])
            ->whereBetween('fecha_cosecha', [$desde, $hasta])
            ->paginate(10);
    }
}
