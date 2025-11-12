<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RespuestaUsuario extends Model
{
    use HasFactory;

    protected $table = 'respuestas_usuarios';
    protected $primaryKey = 'id_respuesta';

    protected $fillable = [
        'correo',
        'id_pregunta',
        'id_categoria',
        'id_subcategoria',
        'seleccion',
        'fecha_respuesta',
    ];

    protected $casts = [
        'seleccion' => 'boolean',
        'fecha_respuesta' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'correo', 'correo');
    }

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class, 'id_pregunta', 'id_pregunta');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function subcategoria()
    {
        return $this->belongsTo(Subcategoria::class, 'id_subcategoria', 'id_subcategoria');
    }
}
