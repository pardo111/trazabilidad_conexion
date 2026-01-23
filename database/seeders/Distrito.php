<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Distrito extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('distritos')->insert([

            /*
        |--------------------------------------------------------------------------
        | AHUACHAPÁN
        |--------------------------------------------------------------------------
        */

            // Ahuachapán Norte (municipio_id = 1)
            ['distrito' => 'Atiquizaya', 'municipio_id' => 1],
            ['distrito' => 'El Refugio', 'municipio_id' => 1],
            ['distrito' => 'San Lorenzo', 'municipio_id' => 1],
            ['distrito' => 'Turín', 'municipio_id' => 1],

            // Ahuachapán Centro (municipio_id = 2)
            ['distrito' => 'Ahuachapán', 'municipio_id' => 2],
            ['distrito' => 'Apaneca', 'municipio_id' => 2],
            ['distrito' => 'Concepción de Ataco', 'municipio_id' => 2],
            ['distrito' => 'Tacuba', 'municipio_id' => 2],

            // Ahuachapán Sur (municipio_id = 3)
            ['distrito' => 'Guaymango', 'municipio_id' => 3],
            ['distrito' => 'Jujutla', 'municipio_id' => 3],
            ['distrito' => 'San Francisco Menéndez', 'municipio_id' => 3],
            ['distrito' => 'San Pedro Puxtla', 'municipio_id' => 3],

            /*
        |--------------------------------------------------------------------------
        | SANTA ANA
        |--------------------------------------------------------------------------
        */

            // Santa Ana Norte (4)
            ['distrito' => 'Masahuat', 'municipio_id' => 4],
            ['distrito' => 'Metapán', 'municipio_id' => 4],
            ['distrito' => 'Santa Rosa Guachipilín', 'municipio_id' => 4],
            ['distrito' => 'Texistepeque', 'municipio_id' => 4],

            // Santa Ana Centro (5)
            ['distrito' => 'Santa Ana', 'municipio_id' => 5],

            // Santa Ana Este (6)
            ['distrito' => 'Coatepeque', 'municipio_id' => 6],
            ['distrito' => 'El Congo', 'municipio_id' => 6],

            // Santa Ana Oeste (7)
            ['distrito' => 'Candelaria de la Frontera', 'municipio_id' => 7],
            ['distrito' => 'Chalchuapa', 'municipio_id' => 7],
            ['distrito' => 'El Porvenir', 'municipio_id' => 7],
            ['distrito' => 'San Antonio Pajonal', 'municipio_id' => 7],
            ['distrito' => 'San Sebastián Salitrillo', 'municipio_id' => 7],
            ['distrito' => 'Santiago de la Frontera', 'municipio_id' => 7],

            /*
        |--------------------------------------------------------------------------
        | SONSONATE
        |--------------------------------------------------------------------------
        */

            // Sonsonate Norte (8)
            ['distrito' => 'Juayúa', 'municipio_id' => 8],
            ['distrito' => 'Nahuizalco', 'municipio_id' => 8],
            ['distrito' => 'Salcoatitán', 'municipio_id' => 8],
            ['distrito' => 'Santa Catarina Masahuat', 'municipio_id' => 8],

            // Sonsonate Centro (9)
            ['distrito' => 'Sonsonate', 'municipio_id' => 9],
            ['distrito' => 'Sonzacate', 'municipio_id' => 9],
            ['distrito' => 'Nahulingo', 'municipio_id' => 9],
            ['distrito' => 'San Antonio del Monte', 'municipio_id' => 9],

            // Sonsonate Este (10)
            ['distrito' => 'Armenia', 'municipio_id' => 10],
            ['distrito' => 'Caluco', 'municipio_id' => 10],
            ['distrito' => 'Cuisnahuat', 'municipio_id' => 10],
            ['distrito' => 'Izalco', 'municipio_id' => 10],
            ['distrito' => 'San Julián', 'municipio_id' => 10],
            ['distrito' => 'Santa Isabel Ishuatán', 'municipio_id' => 10],

            // Sonsonate Oeste (11)
            ['distrito' => 'Acajutla', 'municipio_id' => 11],

            /*
        |--------------------------------------------------------------------------
        | SAN SALVADOR
        |--------------------------------------------------------------------------
        */

            // San Salvador Norte (21)
            ['distrito' => 'Aguilares', 'municipio_id' => 21],
            ['distrito' => 'El Paisnal', 'municipio_id' => 21],
            ['distrito' => 'Guazapa', 'municipio_id' => 21],

            // San Salvador Oeste (22)
            ['distrito' => 'Apopa', 'municipio_id' => 22],
            ['distrito' => 'Nejapa', 'municipio_id' => 22],

            // San Salvador Este (23)
            ['distrito' => 'Ilopango', 'municipio_id' => 23],
            ['distrito' => 'San Martín', 'municipio_id' => 23],
            ['distrito' => 'Soyapango', 'municipio_id' => 23],
            ['distrito' => 'Tonacatepeque', 'municipio_id' => 23],

            // San Salvador Centro (24)
            ['distrito' => 'San Salvador', 'municipio_id' => 24],
            ['distrito' => 'Ayutuxtepeque', 'municipio_id' => 24],
            ['distrito' => 'Cuscatancingo', 'municipio_id' => 24],
            ['distrito' => 'Ciudad Delgado', 'municipio_id' => 24],
            ['distrito' => 'Mejicanos', 'municipio_id' => 24],

            // San Salvador Sur (25)
            ['distrito' => 'Panchimalco', 'municipio_id' => 25],
            ['distrito' => 'Rosario de Mora', 'municipio_id' => 25],
            ['distrito' => 'San Marcos', 'municipio_id' => 25],
            ['distrito' => 'Santo Tomás', 'municipio_id' => 25],
            ['distrito' => 'Santiago Texacuangos', 'municipio_id' => 25],

            /*
        |--------------------------------------------------------------------------
        | MORAZÁN
        |--------------------------------------------------------------------------
        */

            // Morazán Norte (41)
            ['distrito' => 'Arambala', 'municipio_id' => 41],
            ['distrito' => 'Cacaopera', 'municipio_id' => 41],
            ['distrito' => 'Corinto', 'municipio_id' => 41],
            ['distrito' => 'El Rosario', 'municipio_id' => 41],
            ['distrito' => 'Jocoro', 'municipio_id' => 41],
            ['distrito' => 'Meanguera', 'municipio_id' => 41],
            ['distrito' => 'Perquín', 'municipio_id' => 41],
            ['distrito' => 'San Fernando', 'municipio_id' => 41],
            ['distrito' => 'San Isidro', 'municipio_id' => 41],
            ['distrito' => 'Torola', 'municipio_id' => 41],

            // Morazán Sur (42)
            ['distrito' => 'Chilanga', 'municipio_id' => 42],
            ['distrito' => 'Delicias de Concepción', 'municipio_id' => 42],
            ['distrito' => 'El Divisadero', 'municipio_id' => 42],
            ['distrito' => 'Gualococti', 'municipio_id' => 42],
            ['distrito' => 'Guatajiagua', 'municipio_id' => 42],
            ['distrito' => 'Jocoaitique', 'municipio_id' => 42],
            ['distrito' => 'Lolotiquillo', 'municipio_id' => 42],
            ['distrito' => 'Osicala', 'municipio_id' => 42],
            ['distrito' => 'San Carlos', 'municipio_id' => 42],
            ['distrito' => 'San Francisco Gotera', 'municipio_id' => 42],
            ['distrito' => 'San Simón', 'municipio_id' => 42],
            ['distrito' => 'Sensembra', 'municipio_id' => 42],
            ['distrito' => 'Sociedad', 'municipio_id' => 42],
            ['distrito' => 'Yamabal', 'municipio_id' => 42],
            ['distrito' => 'Yoloaiquín', 'municipio_id' => 42],

            /*
        |--------------------------------------------------------------------------
        | LA UNIÓN
        |--------------------------------------------------------------------------
        */

            // La Unión Norte (43)
            ['distrito' => 'Anamorós', 'municipio_id' => 43],
            ['distrito' => 'Bolívar', 'municipio_id' => 43],
            ['distrito' => 'Concepción de Oriente', 'municipio_id' => 43],
            ['distrito' => 'El Sauce', 'municipio_id' => 43],
            ['distrito' => 'Lislique', 'municipio_id' => 43],
            ['distrito' => 'Nueva Esparta', 'municipio_id' => 43],
            ['distrito' => 'Polorós', 'municipio_id' => 43],
            ['distrito' => 'San José', 'municipio_id' => 43],
            ['distrito' => 'Santa Rosa de Lima', 'municipio_id' => 43],

            // La Unión Sur (44)
            ['distrito' => 'Conchagua', 'municipio_id' => 44],
            ['distrito' => 'El Carmen', 'municipio_id' => 44],
            ['distrito' => 'Intipucá', 'municipio_id' => 44],
            ['distrito' => 'La Unión', 'municipio_id' => 44],
            ['distrito' => 'Meanguera del Golfo', 'municipio_id' => 44],
            ['distrito' => 'Pasaquina', 'municipio_id' => 44],
            ['distrito' => 'San Alejo', 'municipio_id' => 44],
            ['distrito' => 'Yayantique', 'municipio_id' => 44],
            ['distrito' => 'Yucuaiquín', 'municipio_id' => 44],

        ]);
    }
}
