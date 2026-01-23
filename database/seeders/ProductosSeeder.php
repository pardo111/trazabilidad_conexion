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
        Productos::insert([

            [
                'producto' => 'Maíz',
                'descripcion' => 'Grano básico utilizado para consumo humano y animal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Frijol',
                'descripcion' => 'Leguminosa rica en proteínas de consumo básico',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Arroz',
                'descripcion' => 'Cereal fundamental en la alimentación diaria',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Sorgo',
                'descripcion' => 'Cereal utilizado para alimentación animal y humana',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Trigo',
                'descripcion' => 'Cereal usado para la producción de harina',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Café',
                'descripcion' => 'Grano utilizado para la producción de bebidas energéticas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Caña de azúcar',
                'descripcion' => 'Cultivo destinado a la producción de azúcar y derivados',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Arveja',
                'descripcion' => 'Leguminosa verde utilizada en la alimentación humana',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Lenteja',
                'descripcion' => 'Leguminosa rica en hierro y proteínas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Garbanzo',
                'descripcion' => 'Leguminosa usada en múltiples preparaciones',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Papa',
                'descripcion' => 'Tubérculo ampliamente utilizado en la cocina',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Yuca',
                'descripcion' => 'Raíz tropical utilizada como alimento básico',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Tomate',
                'descripcion' => 'Hortaliza usada en salsas y ensaladas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Chile',
                'descripcion' => 'Hortaliza utilizada como condimento o alimento',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Cebolla',
                'descripcion' => 'Hortaliza base en la cocina tradicional',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Ajo',
                'descripcion' => 'Hortaliza aromática utilizada como condimento',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Zanahoria',
                'descripcion' => 'Hortaliza rica en vitamina A',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Lechuga',
                'descripcion' => 'Hortaliza de hoja verde para ensaladas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Repollo',
                'descripcion' => 'Hortaliza utilizada en ensaladas y guisos',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Pepino',
                'descripcion' => 'Hortaliza refrescante para consumo fresco',
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'producto' => 'Maíz negro',
                'descripcion' => 'Grano básico utilizado para consumo humano y animal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Frijol negro',
                'descripcion' => 'Leguminosa rica en proteínas y nutrientes',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'producto' => 'Sorgo de otro tipo',
                'descripcion' => 'Cereal resistente a la sequía usado en alimentación animal',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
