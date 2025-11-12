<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interaccion extends Model
{
    use HasFactory;

    protected $table = 'interacciones';
    protected $primaryKey = 'id_interaccion';

    protected $fillable = [
        'correo',
        'id_publicacion',
        'tipo_interaccion',
        'comentario',
        'tiempo_visualizacion',
    ];

    protected $casts = [
        'fecha_interaccion' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'correo', 'correo');
    }

    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class, 'id_publicacion', 'id_publicacion');
    }
}
