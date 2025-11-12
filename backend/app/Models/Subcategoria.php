<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategoria extends Model
{
    use HasFactory;

    protected $table = 'subcategorias';
    protected $primaryKey = 'id_subcategoria';

    protected $fillable = [
        'id_categoria',
        'nombre_subcategoria',
        'hashtag_subcategoria',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class, 'id_subcategoria', 'id_subcategoria');
    }

    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'id_subcategoria', 'id_subcategoria');
    }

    public function respuestas()
    {
        return $this->hasMany(RespuestaUsuario::class, 'id_subcategoria', 'id_subcategoria');
    }
}
