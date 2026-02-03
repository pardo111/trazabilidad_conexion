<?php

namespace Database\Seeders;

use App\Models\rastreo_module\MovimientosInventarios;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\rastreo_module\MovimientosInventariosService;
use Illuminate\Support\Facades\DB;

class MovimientosInventariosSeeder extends Seeder
{


    /**
     * Run the database seeds.
     */
    public function run()
    {
        $service = app(MovimientosInventariosService::class);

        // Orígenes fijos
        $proveedores = [1, 2];
        $puntosOrigen = [3, 4];

        // Establecimientos fijos (sin random)
        $establecimientos = range(5, 24);

        /*
     |---------------------------------------------------------
     | 15 LOTES TOTALES
     | 5 primeros normales
     | 10 adicionales con jerarquía a.b.c
     |---------------------------------------------------------
     */
        $lotes = [
            ['id' => 1,  'origen' => 1, 'cantidad' => 200],
            ['id' => 2,  'origen' => 2, 'cantidad' => 180],
            ['id' => 3,  'origen' => 3, 'cantidad' => 220],
            ['id' => 4,  'origen' => 4, 'cantidad' => 210],
            ['id' => 5,  'origen' => 1, 'cantidad' => 190],

            // 🔹 NUEVOS 10 LOTES → 110kg exactos
            ['id' => 6,  'origen' => 2, 'cantidad' => 110],
            ['id' => 7,  'origen' => 3, 'cantidad' => 110],
            ['id' => 8,  'origen' => 4, 'cantidad' => 110],
            ['id' => 9,  'origen' => 1, 'cantidad' => 110],
            ['id' => 10, 'origen' => 2, 'cantidad' => 110],
            ['id' => 11, 'origen' => 3, 'cantidad' => 110],
            ['id' => 12, 'origen' => 4, 'cantidad' => 110],
            ['id' => 13, 'origen' => 1, 'cantidad' => 110],
            ['id' => 14, 'origen' => 2, 'cantidad' => 110],
            ['id' => 15, 'origen' => 3, 'cantidad' => 110],
        ];

        $movimientosRaiz = [];

        /*
     |---------------------------------------------------------
     | MOVIMIENTO RAÍZ (ENTRADA)
     |---------------------------------------------------------
     */
        foreach ($lotes as $index => $lote) {

            $destino = $establecimientos[$index];

            $mov = $service->create([
                'lote_id' => $lote['id'],
                'unidad_medida' => 'kilogramos',
                'establecimiento_origen_id' => $lote['origen'],
                'establecimiento_destino_id' => $destino,
                'cantidad_movida' => $lote['cantidad'],
                'tipo_movimiento' => 'ENTRADA',
                'fecha_movimiento' => now()->subDays(5),
                'estado' => 'pendiente',
                'usuario_id' => 1,
                'fecha_llego' => now(),
                'observaciones' => 'Ingreso inicial lote',
            ]);

            $service->update($mov->id, ['estado' => 'completado']);

            $movimientosRaiz[$lote['id']] = [
                'codigo' => $mov->codigo_rastreo,
                'destino' => $destino,
                'cantidad' => $lote['cantidad'],
            ];
        }

        /*
     |---------------------------------------------------------
     | SUBLOTES a.b.c (SUMA EXACTA = PADRE)
     |---------------------------------------------------------
     */
        foreach ($movimientosRaiz as $loteId => $info) {

            // Solo para los últimos 10
            if ($loteId < 6) {
                continue;
            }

            // Distribución exacta: 40 + 35 + 35 = 110
            $partes = [40, 35, 35];

            $origenActual = $info['destino'];
            $codigoActual = $info['codigo'];

            foreach ($partes as $i => $cantidad) {

                $destino = $establecimientos[$i % count($establecimientos)];

                $mov = $service->create([
                    'codigo_rastreo' => $codigoActual,
                    'lote_id' => $loteId,
                    'unidad_medida' => 'kilogramos',
                    'establecimiento_origen_id' => $origenActual,
                    'establecimiento_destino_id' => $destino,
                    'cantidad_movida' => $cantidad,
                    'tipo_movimiento' => 'TRASLADO',
                    'fecha_movimiento' => now(),
                    'estado' => 'pendiente',
                    'usuario_id' => 1,
                    'fecha_llego' => now(),
                    'observaciones' => 'Subdivision jerárquica',
                ]);

                $service->update($mov->id, ['estado' => 'completado']);

                // Preparar siguiente nivel (a → b → c)
                $codigoActual = $mov->codigo_rastreo;
                $origenActual = $destino;
            }
        }
    }
}
