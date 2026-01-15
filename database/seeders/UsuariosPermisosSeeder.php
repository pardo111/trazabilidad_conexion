<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsuariosPermisosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('usuarios_permisos')->insert([
            [
                'id_user'=> 1,
                'id_permisos'=>1,
                'estado'=>'activo'
            ]
        ]);
    }
}
