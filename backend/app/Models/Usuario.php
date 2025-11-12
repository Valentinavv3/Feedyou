<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'correo';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'correo',
        'primer_nombre',
        'segundo_nombre',
        'primer_apellido',
        'segundo_apellido',
        'nombre_usuario',
        'contraseña',
        'fecha_nacimiento',
        'genero',
        'fecha_registro',
    ];

    protected $hidden = [
        'contrasena',
    ];

    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    // Relaciones
    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'correo_autor', 'correo');
    }

    public function preferencias()
    {
        return $this->hasMany(PreferenciaTest::class, 'correo', 'correo');
    }

    public function interacciones()
    {
        return $this->hasMany(Interaccion::class, 'correo', 'correo');
    }

    public function chats()
    {
        return $this->hasMany(ChatYoubot::class, 'correo', 'correo');
    }

    public function respuestas()
    {
        return $this->hasMany(RespuestaUsuario::class, 'correo', 'correo');
    }

}
