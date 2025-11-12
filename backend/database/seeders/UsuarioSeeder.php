<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // Desactivar temporalmente validación de FK
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Usuario::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $usuarios = [
            [
                'correo' => 'ana@feedyou.com',
                'primer_nombre' => 'Ana',
                'segundo_nombre' => '',
                'primer_apellido' => 'García',
                'segundo_apellido' => '',
                'nombre_usuario' => 'ana123',
                'contraseña' => 'password123',
                'fecha_nacimiento' => '1990-01-01',
                'genero' => 'Femenino',
                'fecha_registro' => now(),
            ],
            [
                'correo' => 'carlos@feedyou.com',
                'primer_nombre' => 'Carlos',
                'segundo_nombre' => '',
                'primer_apellido' => 'Ruiz',
                'segundo_apellido' => '',
                'nombre_usuario' => 'carlos123',
                'contraseña' => 'password123',
                'fecha_nacimiento' => '1990-02-02',
                'genero' => 'Masculino',
                'fecha_registro' => now(),
            ],
            [
                'correo' => 'maria@feedyou.com',
                'primer_nombre' => 'María',
                'segundo_nombre' => '',
                'primer_apellido' => 'López',
                'segundo_apellido' => '',
                'nombre_usuario' => 'maria123',
                'contraseña' => 'password123',
                'fecha_nacimiento' => '1990-03-03',
                'genero' => 'Femenino',
                'fecha_registro' => now(),
            ],
            [
                'correo' => 'juan@feedyou.com',
                'primer_nombre' => 'Juan',
                'segundo_nombre' => '',
                'primer_apellido' => 'Pérez',
                'segundo_apellido' => '',
                'nombre_usuario' => 'juan123',
                'contraseña' => 'password123',
                'fecha_nacimiento' => '1990-04-04',
                'genero' => 'Masculino',
                'fecha_registro' => now(),
            ],
            [
                'correo' => 'laura@feedyou.com',
                'primer_nombre' => 'Laura',
                'segundo_nombre' => '',
                'primer_apellido' => 'Martínez',
                'segundo_apellido' => '',
                'nombre_usuario' => 'laura123',
                'contraseña' => 'password123',
                'fecha_nacimiento' => '1990-05-05',
                'genero' => 'Otro',
                'fecha_registro' => now(),
            ],
        ];

        foreach ($usuarios as $usuario) {
            // Encriptar la contraseña
            $usuario['contraseña'] = Hash::make($usuario['contraseña']);
            Usuario::create($usuario);
        }
    }
}
