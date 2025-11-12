<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PreferenciaTest extends Model
{
    use HasFactory;

    protected $table = 'preferencias_test';
    protected $primaryKey = 'id_preferencia';

    protected $fillable = [
        'correo',
        'id_categoria',
        'id_subcategoria',
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'correo', 'correo');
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
