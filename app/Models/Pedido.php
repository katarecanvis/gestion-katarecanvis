<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $fillable = [
        'proveedor',
        'telefono_cliente',
        'nombre_cliente',
        'referencias',
        'precio_final',
        'paga_senial',
        'usuario_registra',
        'created_at'
    ];

    
    protected $casts = [
        'referencias' => 'array',
        'precio_final' => 'integer',
        'paga_senial' => 'integer',
    ];

    /**
     * Relación: Un usuario puede registrar muchos pedidos.
     * El campo local es 'usuario_registra' (email del usuario que registra el pedido)
     * El campo foráneo es 'email' en la tabla/modelo User.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_registra', 'email');
    }
}
