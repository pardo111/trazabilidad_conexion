<?php

namespace Database\Seeders;

use App\Models\productos_module\Categorias;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            ['categoria' => 'Fertilizantes de algun otro tipo', 'estado' => 'activo'],
            ['categoria' => 'Plaguicidas', 'estado' => 'activo'],
            ['categoria' => 'Herbicidas de algun otro tipo', 'estado' => 'activo'],
            ['categoria' => 'Insecticidas', 'estado' => 'activo'],
            ['categoria' => 'Fungicidas', 'estado' => 'activo'],
            ['categoria' => 'Semillas', 'estado' => 'activo'],
            ['categoria' => 'Biofertilizantes', 'estado' => 'activo'],
            ['categoria' => 'Abonos orgánicos', 'estado' => 'activo'],
            ['categoria' => 'Reguladores de crecimiento', 'estado' => 'activo'],
            ['categoria' => 'Mejoradores de suelo', 'estado' => 'activo'],
            ['categoria' => 'Correctores nutricionales', 'estado' => 'activo'],
            ['categoria' => 'Micronutrientes', 'estado' => 'activo'],
            ['categoria' => 'Macronutrientes', 'estado' => 'activo'],
            ['categoria' => 'Enmiendas agrícolas', 'estado' => 'activo'],
            ['categoria' => 'Control biológico', 'estado' => 'activo'],
            ['categoria' => 'Acondicionadores de suelo', 'estado' => 'activo'],
            ['categoria' => 'Estimulantes foliares', 'estado' => 'activo'],
            ['categoria' => 'Sustratos', 'estado' => 'activo'],
            ['categoria' => 'Productos fitosanitarios', 'estado' => 'activo'],
            ['categoria' => 'Nutrientes líquidos', 'estado' => 'activo'],
            ['categoria' => 'Fertilizantes', 'estado' => 'activo'],
            ['categoria' => 'Pesticidas',    'estado' => 'activo'],
            ['categoria' => 'Herbicidas',     'estado' => 'activo'],
        ];

        Categorias::insert(array_map(fn($c) => [
            ...$c,
            'created_at' => now(),
            'updated_at' => now(),
        ], $categorias));
    }
}
