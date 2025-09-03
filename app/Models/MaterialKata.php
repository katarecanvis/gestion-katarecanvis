<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialKata extends Model
{
    use HasFactory;

    protected $fillable = [
        'articulo',
        'descripcion',
        'cantidad_aproximada',
        'usuario_registra',
        'confirmado',
    ];

    
    /**
     * Relación: Un usuario puede registrar muchos materiales.
     * El campo local es 'usuario_registra' (email del usuario que registra el material)
     * El campo foráneo es 'email' en la tabla/modelo User.
    */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_registra', 'email');
    }
}
