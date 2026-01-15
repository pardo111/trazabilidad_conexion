<?php

namespace Database\Seeders;

use App\Models\productos_module\Productos;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Productosw::insert([
            [
                'producto' => 'Maíz',
                'descripcion' => 'Grano básico utilizado para consumo humano y animal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Frijol',
                'descripcion' => 'Leguminosa rica en proteínas y nutrientes',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Sorgo',
                'descripcion' => 'Cereal resistente a la sequía usado en alimentación animal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
