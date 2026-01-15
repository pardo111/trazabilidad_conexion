<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriasProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
               DB::table('categorias_productos')->insert([
            [
                'producto_id'  => 1,
                'categoria_id' => 1,
                'estado'       => 'activo',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'producto_id'  => 1,
                'categoria_id' => 2,
                'estado'       => 'activo',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'producto_id'  => 2,
                'categoria_id' => 3,
                'estado'       => 'activo',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);

    }
}
