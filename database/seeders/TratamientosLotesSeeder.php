<?php

namespace Database\Seeders;

use App\Models\productos_module\TratamientosLotes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TratamientosLotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TratamientosLotes::insert([
            [
                'tratamiento_id' => 1,
                'lote_id' => 1,
                'estado' => 'activo',
                'fecha_aplicacion' => '2025-01-15',
                'cantidad_aplicada' => 25.50,
                'unidad_medida' => 'kilogramos',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tratamiento_id' => 2,
                'lote_id' => 1,
                'estado' => 'activo',
                'fecha_aplicacion' => '2025-02-10',
                'cantidad_aplicada' => 10.00,
                'unidad_medida' => 'litros',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tratamiento_id' => 3,
                'lote_id' => 2,
                'estado' => 'inactivo',
                'fecha_aplicacion' => '2025-03-05',
                'cantidad_aplicada' => 5.75,
                'unidad_medida' => 'libras',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
