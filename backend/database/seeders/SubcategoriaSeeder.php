<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subcategoria;
use Illuminate\Support\Facades\DB;

class SubcategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Subcategoria::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $subcategorias = [
            // Tecnología (1)
            ['id_subcategoria' => 1, 'id_categoria' => 1, 'nombre_subcategoria' => 'Inteligencia Artificial', 'hashtag_subcategoria' => '#AI'],
            ['id_subcategoria' => 2, 'id_categoria' => 1, 'nombre_subcategoria' => 'Desarrollo Web', 'hashtag_subcategoria' => '#WebDev'],
            ['id_subcategoria' => 3, 'id_categoria' => 1, 'nombre_subcategoria' => 'Gadgets', 'hashtag_subcategoria' => '#Gadgets'],
            ['id_subcategoria' => 4, 'id_categoria' => 1, 'nombre_subcategoria' => 'Ciberseguridad', 'hashtag_subcategoria' => '#CyberSec'],

            // Deportes (2)
            ['id_subcategoria' => 5, 'id_categoria' => 2, 'nombre_subcategoria' => 'Fútbol', 'hashtag_subcategoria' => '#Soccer'],
            ['id_subcategoria' => 6, 'id_categoria' => 2, 'nombre_subcategoria' => 'Fitness', 'hashtag_subcategoria' => '#Fitness'],
            ['id_subcategoria' => 7, 'id_categoria' => 2, 'nombre_subcategoria' => 'Baloncesto', 'hashtag_subcategoria' => '#Basketball'],
            ['id_subcategoria' => 8, 'id_categoria' => 2, 'nombre_subcategoria' => 'Deportes Extremos', 'hashtag_subcategoria' => '#Extreme'],

            // Entretenimiento (3)
            ['id_subcategoria' => 9, 'id_categoria' => 3, 'nombre_subcategoria' => 'Cine', 'hashtag_subcategoria' => '#Movies'],
            ['id_subcategoria' => 10, 'id_categoria' => 3, 'nombre_subcategoria' => 'Música', 'hashtag_subcategoria' => '#Music'],
            ['id_subcategoria' => 11, 'id_categoria' => 3, 'nombre_subcategoria' => 'Series', 'hashtag_subcategoria' => '#TVShows'],
            ['id_subcategoria' => 12, 'id_categoria' => 3, 'nombre_subcategoria' => 'Gaming', 'hashtag_subcategoria' => '#Gaming'],

            // Gastronomía (4)
            ['id_subcategoria' => 13, 'id_categoria' => 4, 'nombre_subcategoria' => 'Recetas', 'hashtag_subcategoria' => '#Recipes'],
            ['id_subcategoria' => 14, 'id_categoria' => 4, 'nombre_subcategoria' => 'Restaurantes', 'hashtag_subcategoria' => '#Restaurants'],
            ['id_subcategoria' => 15, 'id_categoria' => 4, 'nombre_subcategoria' => 'Cocina Internacional', 'hashtag_subcategoria' => '#WorldFood'],
            ['id_subcategoria' => 16, 'id_categoria' => 4, 'nombre_subcategoria' => 'Postres', 'hashtag_subcategoria' => '#Desserts'],

            // Viajes (5)
            ['id_subcategoria' => 17, 'id_categoria' => 5, 'nombre_subcategoria' => 'Destinos', 'hashtag_subcategoria' => '#Destinations'],
            ['id_subcategoria' => 18, 'id_categoria' => 5, 'nombre_subcategoria' => 'Aventura', 'hashtag_subcategoria' => '#Adventure'],
            ['id_subcategoria' => 19, 'id_categoria' => 5, 'nombre_subcategoria' => 'Cultura', 'hashtag_subcategoria' => '#Culture'],
            ['id_subcategoria' => 20, 'id_categoria' => 5, 'nombre_subcategoria' => 'Tips de Viaje', 'hashtag_subcategoria' => '#TravelTips'],

            // Salud (6)
            ['id_subcategoria' => 21, 'id_categoria' => 6, 'nombre_subcategoria' => 'Nutrición', 'hashtag_subcategoria' => '#Nutrition'],
            ['id_subcategoria' => 22, 'id_categoria' => 6, 'nombre_subcategoria' => 'Bienestar', 'hashtag_subcategoria' => '#Wellness'],
            ['id_subcategoria' => 23, 'id_categoria' => 6, 'nombre_subcategoria' => 'Yoga', 'hashtag_subcategoria' => '#Yoga'],
            ['id_subcategoria' => 24, 'id_categoria' => 6, 'nombre_subcategoria' => 'Medicina', 'hashtag_subcategoria' => '#Medicine'],

            // Educación (7)
            ['id_subcategoria' => 25, 'id_categoria' => 7, 'nombre_subcategoria' => 'Idiomas', 'hashtag_subcategoria' => '#Languages'],
            ['id_subcategoria' => 26, 'id_categoria' => 7, 'nombre_subcategoria' => 'Ciencia', 'hashtag_subcategoria' => '#Science'],
            ['id_subcategoria' => 27, 'id_categoria' => 7, 'nombre_subcategoria' => 'Historia', 'hashtag_subcategoria' => '#History'],
            ['id_subcategoria' => 28, 'id_categoria' => 7, 'nombre_subcategoria' => 'Matemáticas', 'hashtag_subcategoria' => '#Math'],

            // Moda (8)
            ['id_subcategoria' => 29, 'id_categoria' => 8, 'nombre_subcategoria' => 'Tendencias', 'hashtag_subcategoria' => '#Trends'],
            ['id_subcategoria' => 30, 'id_categoria' => 8, 'nombre_subcategoria' => 'Estilo', 'hashtag_subcategoria' => '#Style'],
            ['id_subcategoria' => 31, 'id_categoria' => 8, 'nombre_subcategoria' => 'Belleza', 'hashtag_subcategoria' => '#Beauty'],
            ['id_subcategoria' => 32, 'id_categoria' => 8, 'nombre_subcategoria' => 'Accesorios', 'hashtag_subcategoria' => '#Accessories'],

            // Arte (9)
            ['id_subcategoria' => 33, 'id_categoria' => 9, 'nombre_subcategoria' => 'Pintura', 'hashtag_subcategoria' => '#Painting'],
            ['id_subcategoria' => 34, 'id_categoria' => 9, 'nombre_subcategoria' => 'Fotografía', 'hashtag_subcategoria' => '#Photography'],
            ['id_subcategoria' => 35, 'id_categoria' => 9, 'nombre_subcategoria' => 'Diseño', 'hashtag_subcategoria' => '#Design'],
            ['id_subcategoria' => 36, 'id_categoria' => 9, 'nombre_subcategoria' => 'Escultura', 'hashtag_subcategoria' => '#Sculpture'],

            // Negocios (10)
            ['id_subcategoria' => 37, 'id_categoria' => 10, 'nombre_subcategoria' => 'Emprendimiento', 'hashtag_subcategoria' => '#Startup'],
            ['id_subcategoria' => 38, 'id_categoria' => 10, 'nombre_subcategoria' => 'Marketing', 'hashtag_subcategoria' => '#Marketing'],
            ['id_subcategoria' => 39, 'id_categoria' => 10, 'nombre_subcategoria' => 'Finanzas', 'hashtag_subcategoria' => '#Finance'],
            ['id_subcategoria' => 40, 'id_categoria' => 10, 'nombre_subcategoria' => 'Productividad', 'hashtag_subcategoria' => '#Productivity'],
        ];

        foreach ($subcategorias as $subcategoria) {
            Subcategoria::create($subcategoria);
        }
    }
}
