<?php

namespace Database\Seeders;

use App\Models\productos_module\Tratamientos;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TratamientosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tratamientos::insert([
            [
                'tratamiento' => 'Fertilización inicial',
                'tipo' => 1,
                'estado' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tratamiento' => 'Control de plagas',
                'tipo' => 1,
                'estado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tratamiento' => 'Riego programado',
                'tipo' =>2,
                'estado' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
