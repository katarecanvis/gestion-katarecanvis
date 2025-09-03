<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deuda extends Model
{
    use HasFactory;

    protected $table = 'deudas';

    protected $fillable = [
        'nombre_cliente',
        'telefono',
        'cantidad_inicial',
        'cantidad_actual',
        'fecha_creacion',
        'estado_deuda',
        'productos',
        'descripcion',
        'usuario_registra',
        'created_at',
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
        'productos' => 'array',
        'cantidad_inicial' => 'integer',
        'cantidad_actual' => 'integer',
    ];

      
    /**
     * Relación: Un usuario puede registrar muchas deudas.
     * El campo local es 'usuario_registra' (email del usuario que registra la deuda)
     * El campo foráneo es 'email' en la tabla/modelo User.
    */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_registra', 'email');
    }
}
