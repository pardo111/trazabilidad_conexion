<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          DB::table('users')->insert([
                'email'       =>   'pardovelcari111@gmail.com',
                'password'   => Hash::make('Qwe123#@!'),
                'id_persona' => '1'
            ]);
        
        $faker = Faker::create('es_ES');
        $personasIds = DB::table('personas')->pluck('id');

        foreach ($personasIds as $index => $personaId) {
            DB::table('users')->insert([
                'email'       =>$faker->email,
                'password'   => Hash::make('Pass1!'),
                'id_persona' => $personaId
            ]);
        }
    }
}
