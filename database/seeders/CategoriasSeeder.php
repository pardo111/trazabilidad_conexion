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
            ['categoria' => 'Fertilizantes', 'estado' => 'activo'],
            ['categoria' => 'Pesticidas',    'estado' => 'activo'],
            ['categoria' => 'Herbicidas',     'estado' => 'activo'],
        ];

        Categorias::insert(array_map(fn ($c) => [
            ...$c,
            'created_at' => now(),
            'updated_at' => now(),
        ], $categorias));
    }
}
