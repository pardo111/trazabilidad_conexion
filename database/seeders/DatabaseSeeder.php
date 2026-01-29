<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

       $this->call([
            PermisosSeeder::class,
            PersonasSeeder::class,
            UserSeeder::class,
            UsuariosPermisosSeeder::class,
            CategoriasSeeder::class,
            ProductosSeeder::class,
            CategoriasProductosSeeder::class,
            LotesSeeder::class,
            TratamientosSeeder::class,
            TratamientosLotesSeeder::class,
            EstablecimientosSeeder::class,
            TelefonosPersonaSeeder::class,
            InventariosSeeder::class,
            MovimientosInventariosSeeder::class,
            Departamento::class,
            Municipio::class,
            Distrito::class
        ]);
    }
}
