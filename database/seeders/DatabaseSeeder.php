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
        // User::factory(10)->create();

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
            // Añade aquí cualquier otro seeder que necesites
        ]);
    }
}
