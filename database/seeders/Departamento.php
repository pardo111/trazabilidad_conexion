<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Departamento extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('departamentos')->insert([
        ['id' => 1,  'departamento' => 'Ahuachapán'],
        ['id' => 2,  'departamento' => 'Santa Ana'],
        ['id' => 3,  'departamento' => 'Sonsonate'],
        ['id' => 4,  'departamento' => 'Chalatenango'],
        ['id' => 5,  'departamento' => 'La Libertad'],
        ['id' => 6,  'departamento' => 'San Salvador'],
        ['id' => 7,  'departamento' => 'Cuscatlán'],
        ['id' => 8,  'departamento' => 'La Paz'],
        ['id' => 9,  'departamento' => 'Cabañas'],
        ['id' => 10, 'departamento' => 'San Vicente'],
        ['id' => 11, 'departamento' => 'Usulután'],
        ['id' => 12, 'departamento' => 'San Miguel'],
        ['id' => 13, 'departamento' => 'Morazán'],
        ['id' => 14, 'departamento' => 'La Unión'],
    ]);
}

}
