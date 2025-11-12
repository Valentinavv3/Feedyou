<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publicacion;

class PublicacionSeeder extends Seeder
{
    public function run(): void
    {
        // NOTA: No truncar categorías ni subcategorías aquí para no romper las FKs

        $publicaciones = [
            [
                'correo_autor' => 'ana@feedyou.com',
                'id_categoria' => 1,
                'id_subcategoria' => 1,
                'titulo' => 'El futuro de la IA en 2025',
                'descripcion' => 'Exploramos las tendencias más importantes en inteligencia artificial y cómo están transformando nuestras vidas cotidianas.',
                'tipo' => 'articulo',
                'estado' => 'aprobado',
            ],
            [
                'correo_autor' => 'carlos@feedyou.com',
                'id_categoria' => 2,
                'id_subcategoria' => 6,
                'titulo' => 'Rutina de 20 minutos para principiantes',
                'descripcion' => 'Una rutina efectiva que puedes hacer en casa sin equipamiento. ¡Perfecta para empezar tu día con energía!',
                'tipo' => 'video',
                'estado' => 'aprobado',
            ],
            [
                'correo_autor' => 'maria@feedyou.com',
                'id_categoria' => 4,
                'id_subcategoria' => 13,
                'titulo' => 'Pasta carbonara auténtica italiana',
                'descripcion' => 'La receta tradicional de la carbonara, paso a paso. Sin crema, solo ingredientes originales como en Roma.',
                'tipo' => 'imagen',
                'estado' => 'aprobado',
            ],
            [
                'correo_autor' => 'juan@feedyou.com',
                'id_categoria' => 5,
                'id_subcategoria' => 17,
                'titulo' => 'Los 10 destinos más increíbles de 2025',
                'descripcion' => 'Descubre lugares únicos que debes visitar este año. Desde playas paradisíacas hasta ciudades históricas.',
                'tipo' => 'articulo',
                'estado' => 'aprobado',
            ],
            [
                'correo_autor' => 'laura@feedyou.com',
                'id_categoria' => 3,
                'id_subcategoria' => 12,
                'titulo' => 'Los mejores juegos indie de 2024',
                'descripcion' => 'Una selección de juegos independientes que no te puedes perder. Creatividad y diversión garantizadas.',
                'tipo' => 'video',
                'estado' => 'aprobado',
            ],
        ];

        foreach ($publicaciones as $publicacion) {
            Publicacion::create($publicacion);
        }
    }
}
