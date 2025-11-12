<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    use HasFactory;

    protected $table = 'publicaciones';
    protected $primaryKey = 'id_publicacion';

    protected $fillable = [
        'correo_autor',
        'id_categoria',
        'id_subcategoria',
        'titulo',
        'descripcion',
        'tipo',
        'url_media',
        'enlace_externo',
        'estado',
        'fecha_publicacion',
    ];

    protected $casts = [
        'fecha_publicacion' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'correo_autor', 'correo');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function subcategoria()
    {
        return $this->belongsTo(Subcategoria::class, 'id_subcategoria', 'id_subcategoria');
    }

    public function interacciones()
    {
        return $this->hasMany(Interaccion::class, 'id_publicacion', 'id_publicacion');
    }
}
