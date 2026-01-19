<?php

namespace Database\Seeders;

use App\Models\productos_module\Lotes;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('lotes')->insert([
            [
                'estado' => 'activo',
                'unidad_medida' => 'kilogramos',
                'codigo_consulta_datos' => 'LOT-001',
                'cantidad' => 125.50,
                'fecha_siembra' => '2024-01-15',
                'fecha_cosecha' => null,
                'producto_id' => 1,
                'persona_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'estado' => 'activo',
                'unidad_medida' => 'litros',
                'codigo_consulta_datos' => 'LOT-002',
                'cantidad' => 80.00,
                'fecha_siembra' => '2023-11-20',
                'fecha_cosecha' => '2024-02-25',
                'producto_id' => 2,
                'persona_id' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'estado' => 'inactivo',
                'unidad_medida' => 'libras',
                'codigo_consulta_datos' => 'LOT-003',
                'cantidad' => 300.75,
                'fecha_siembra' => '2023-08-10',
                'fecha_cosecha' => '2023-12-01',
                'producto_id' => 3,
                'persona_id' => 2,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'estado' => 'activo',
                'unidad_medida' => 'kilogramos',
                'codigo_consulta_datos' => 'LOT-004',
                'cantidad' => 50.00,
                'fecha_siembra' => '2024-03-05',
                'fecha_cosecha' => null,
                'producto_id' => 1,
                'persona_id' => 3,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
