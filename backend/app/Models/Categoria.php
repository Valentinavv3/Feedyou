<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table = 'categorias';
    protected $primaryKey = 'id_categoria';

    protected $fillable = [
        'nombre_categoria',
        'hashtag_categoria',
    ];

    public function subcategorias()
    {
        return $this->hasMany(Subcategoria::class, 'id_categoria', 'id_categoria');
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class, 'id_categoria', 'id_categoria');
    }

    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'id_categoria', 'id_categoria');
    }

    public function respuestas()
    {
        return $this->hasMany(RespuestaUsuario::class, 'id_categoria', 'id_categoria');
    }
}
