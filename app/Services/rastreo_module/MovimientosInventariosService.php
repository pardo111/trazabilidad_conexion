<?php

namespace App\Services\rastreo_module;

use App\Models\rastreo_module\Establecimientos;
use App\Models\rastreo_module\Inventarios;
use App\Models\rastreo_module\MovimientosInventarios;
use Illuminate\Support\Facades\DB;

class MovimientosInventariosService
{


    private MovimientosInventarios $model;
    private Inventarios $inventarios;
    public function __construct(MovimientosInventarios $model, Inventarios $inventarios)
    {
        $this->inventarios = $inventarios;
        $this->model = $model;
    }
    function create($data)
    {
        return DB::transaction(function () use ($data) {
            //verifica y crea el codigo segun sea necesario crearlo o modificarlo
            $codigoPadre = $data['codigo_rastreo'] ?? null;
            $data['codigo_rastreo'] = CodigoMovimientoService::generar($codigoPadre);

            $establecimiento_origen = Establecimientos::findOrFail($data['establecimiento_origen_id']);
            //verifico si es proveedor o no
            if (
                $establecimiento_origen->tipo != 'proveedor' &&
                $establecimiento_origen->tipo != 'Punto de Origen de Lotes'

            ) {
                $inventarioOrigen = $this->inventarios
                    ->where('establecimiento_id', $data['establecimiento_origen_id'])
                    ->where('lote_id', $data['lote_id'])
                    ->lockForUpdate()
                    ->first();

                if (!$inventarioOrigen || $inventarioOrigen->cantidad_actual < $data['cantidad_movida']) {
                    throw new \Exception('Stock insuficiente');
                }

                $inventarioOrigen->decrement('cantidad_actual', $data['cantidad_movida']);
            };
            //verifica si existe o lo crea
            $inventarioDestino = $this->inventarios->firstOrCreate(
                [
                    'establecimiento_id' => $data['establecimiento_destino_id'],
                    'lote_id' => $data['lote_id'],
                ],
                [
                    'codigo_rastreo' => $data['codigo_rastreo'],
                    'cantidad_actual' => 0,
                    'unidad_medida' => $data['unidad_medida'],
                ]
            );

            return $this->model::create($data);
        });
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

    function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {

            $ruta = $this->model
                ->lockForUpdate()
                ->findOrFail($id);

            $estadoAnterior = $ruta->estado;
            $estadoNuevo = $data['estado'] ?? $estadoAnterior;

            // Si no cambia estado, solo update normal
            if ($estadoAnterior === $estadoNuevo) {
                $ruta->update($data);
                return $ruta;
            }

            // COMPLETADO
            if ($estadoNuevo === 'completado') {
                $inventario = $this->inventarios
                    ->where('establecimiento_id', $ruta->establecimiento_destino_id)
                    ->where('lote_id', $ruta->lote_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $inventario->increment('cantidad_actual', $ruta->cantidad_movida);
            }

            // CANCELADO
            if ($estadoNuevo === 'cancelado') {
                $inventario = $this->inventarios
                    ->where('establecimiento_id', $ruta->establecimiento_origen_id)
                    ->where('lote_id', $ruta->lote_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $inventario->increment('cantidad_actual', $ruta->cantidad_movida);
            }

            $ruta->update($data);

            return $ruta;
        });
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
            ->where('codigo_rastreo',   $code)
            ->paginate(10);
    }


    function rastreo(string $codigo)
    {
        $partes = explode('.', $codigo);

        $codigos = [];
        $acumulado = array_shift($partes); // lot-003

        $codigos[] = $acumulado;

        foreach ($partes as $parte) {
            $acumulado .= '.' . $parte;
            $codigos[] = $acumulado;
        }
        // dd($codigos);
        return $this->model
            ->whereIn('codigo_rastreo', $codigos)
            ->get();
    }
}
