<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Categoria::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categorias = [
            ['id_categoria' => 1, 'nombre_categoria' => 'Tecnología', 'hashtag_categoria' => '#Tech'],
            ['id_categoria' => 2, 'nombre_categoria' => 'Deportes', 'hashtag_categoria' => '#Sports'],
            ['id_categoria' => 3, 'nombre_categoria' => 'Entretenimiento', 'hashtag_categoria' => '#Entertainment'],
            ['id_categoria' => 4, 'nombre_categoria' => 'Gastronomía', 'hashtag_categoria' => '#Food'],
            ['id_categoria' => 5, 'nombre_categoria' => 'Viajes', 'hashtag_categoria' => '#Travel'],
            ['id_categoria' => 6, 'nombre_categoria' => 'Salud', 'hashtag_categoria' => '#Health'],
            ['id_categoria' => 7, 'nombre_categoria' => 'Educación', 'hashtag_categoria' => '#Education'],
            ['id_categoria' => 8, 'nombre_categoria' => 'Moda', 'hashtag_categoria' => '#Fashion'],
            ['id_categoria' => 9, 'nombre_categoria' => 'Arte', 'hashtag_categoria' => '#Art'],
            ['id_categoria' => 10, 'nombre_categoria' => 'Negocios', 'hashtag_categoria' => '#Business'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
