<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatYoubot extends Model
{
    use HasFactory;

    protected $table = 'chat_youbot';
    protected $primaryKey = 'id_chat';

    protected $fillable = [
        'correo',
        'pregunta',
        'respuesta',
        'tipo',
        'conversacion_completa',
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'correo', 'correo');
    }
}
