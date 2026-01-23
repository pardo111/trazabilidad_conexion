<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use App\Models\personas_module\Personas;

class PersonasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('personas')->insert([
            'nombres'   => 'Ricardo',
            'apellidos' => 'Press',
            'DUI'       => '06414555-3',
            'direccion' => 'mi casita',
            'municipio_id' => random_int(1, 262)
        ]);
        $faker = Faker::create('es_ES');

        for ($i = 0; $i < 24; $i++) {
            DB::table('personas')->insert([
                'nombres'   => $faker->firstName,
                'apellidos' => $faker->lastName,
                'DUI'       => $faker->unique()->numerify('#######-#'),
                'direccion' => $faker->address,
                'municipio_id' => random_int(1, 262)
            ]);
        }
    }
}
