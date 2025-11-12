<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategoriaSeeder::class,
            SubcategoriaSeeder::class,
            UsuarioSeeder::class,
            PublicacionSeeder::class,
        ]);
    }
}
