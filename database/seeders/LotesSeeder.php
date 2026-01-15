<?php

namespace Database\Seeders;

use App\Models\productos_module\Lotes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LotesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Lotes::insert([
            [
                'estado' => 'activo',
                'unidad_medida' => 'kilogramos',
                'cantidad' => 1500.50,
                'fecha_siembra' => '2025-01-10',
                'fecha_cosecha' => null,
                'producto_id' => 1,
                'persona_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'estado' => 'activo',
                'unidad_medida' => 'litros',
                'cantidad' => 320.75,
                'fecha_siembra' => '2025-02-05',
                'fecha_cosecha' => '2025-06-20',
                'producto_id' => 2,
                'persona_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'estado' => 'inactivo',
                'unidad_medida' => 'libras',
                'cantidad' => 500.00,
                'fecha_siembra' => '2024-11-15',
                'fecha_cosecha' => '2025-03-01',
                'producto_id' => 3,
                'persona_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
