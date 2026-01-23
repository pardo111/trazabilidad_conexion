<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Municipio extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('municipios')->insert([
        // AHUACHAPÁN
        ['id' => 1, 'municipio' => 'Ahuachapán Norte', 'departamento_id' => 1],
        ['id' => 2, 'municipio' => 'Ahuachapán Centro', 'departamento_id' => 1],
        ['id' => 3, 'municipio' => 'Ahuachapán Sur', 'departamento_id' => 1],

        // SANTA ANA
        ['id' => 4, 'municipio' => 'Santa Ana Norte', 'departamento_id' => 2],
        ['id' => 5, 'municipio' => 'Santa Ana Centro', 'departamento_id' => 2],
        ['id' => 6, 'municipio' => 'Santa Ana Este', 'departamento_id' => 2],
        ['id' => 7, 'municipio' => 'Santa Ana Oeste', 'departamento_id' => 2],

        // SONSONATE
        ['id' => 8, 'municipio' => 'Sonsonate Norte', 'departamento_id' => 3],
        ['id' => 9, 'municipio' => 'Sonsonate Centro', 'departamento_id' => 3],
        ['id' => 10,'municipio' => 'Sonsonate Este', 'departamento_id' => 3],
        ['id' => 11,'municipio' => 'Sonsonate Oeste', 'departamento_id' => 3],

        // CHALATENANGO
        ['id' => 12,'municipio' => 'Chalatenango Norte', 'departamento_id' => 4],
        ['id' => 13,'municipio' => 'Chalatenango Centro', 'departamento_id' => 4],
        ['id' => 14,'municipio' => 'Chalatenango Sur', 'departamento_id' => 4],

        // LA LIBERTAD
        ['id' => 15,'municipio' => 'La Libertad Norte', 'departamento_id' => 5],
        ['id' => 16,'municipio' => 'La Libertad Centro', 'departamento_id' => 5],
        ['id' => 17,'municipio' => 'La Libertad Este', 'departamento_id' => 5],
        ['id' => 18,'municipio' => 'La Libertad Costa', 'departamento_id' => 5],
        ['id' => 19,'municipio' => 'La Libertad Sur', 'departamento_id' => 5],
        ['id' => 20,'municipio' => 'La Libertad Oeste', 'departamento_id' => 5],

        // SAN SALVADOR
        ['id' => 21,'municipio' => 'San Salvador Norte', 'departamento_id' => 6],
        ['id' => 22,'municipio' => 'San Salvador Oeste', 'departamento_id' => 6],
        ['id' => 23,'municipio' => 'San Salvador Este', 'departamento_id' => 6],
        ['id' => 24,'municipio' => 'San Salvador Centro', 'departamento_id' => 6],
        ['id' => 25,'municipio' => 'San Salvador Sur', 'departamento_id' => 6],

        // CUSCATLÁN
        ['id' => 26,'municipio' => 'Cuscatlán Norte', 'departamento_id' => 7],
        ['id' => 27,'municipio' => 'Cuscatlán Sur', 'departamento_id' => 7],

        // LA PAZ
        ['id' => 28,'municipio' => 'La Paz Oeste', 'departamento_id' => 8],
        ['id' => 29,'municipio' => 'La Paz Centro', 'departamento_id' => 8],
        ['id' => 30,'municipio' => 'La Paz Este', 'departamento_id' => 8],

        // CABAÑAS
        ['id' => 31,'municipio' => 'Cabañas Oeste', 'departamento_id' => 9],
        ['id' => 32,'municipio' => 'Cabañas Este', 'departamento_id' => 9],

        // SAN VICENTE
        ['id' => 33,'municipio' => 'San Vicente Norte', 'departamento_id' => 10],
        ['id' => 34,'municipio' => 'San Vicente Sur', 'departamento_id' => 10],

        // USULUTÁN
        ['id' => 35,'municipio' => 'Usulután Norte', 'departamento_id' => 11],
        ['id' => 36,'municipio' => 'Usulután Oeste', 'departamento_id' => 11],
        ['id' => 37,'municipio' => 'Usulután Este', 'departamento_id' => 11],

        // SAN MIGUEL
        ['id' => 38,'municipio' => 'San Miguel Norte', 'departamento_id' => 12],
        ['id' => 39,'municipio' => 'San Miguel Centro', 'departamento_id' => 12],
        ['id' => 40,'municipio' => 'San Miguel Oeste', 'departamento_id' => 12],

        // MORAZÁN
        ['id' => 41,'municipio' => 'Morazán Norte', 'departamento_id' => 13],
        ['id' => 42,'municipio' => 'Morazán Sur', 'departamento_id' => 13],

        // LA UNIÓN
        ['id' => 43,'municipio' => 'La Unión Norte', 'departamento_id' => 14],
        ['id' => 44,'municipio' => 'La Unión Sur', 'departamento_id' => 14],
    ]);
}

}
