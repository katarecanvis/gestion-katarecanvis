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
        'precio_producto',
        'paga_senial',
    ];

    
    protected $casts = [
        'referencias' => 'array',
        'precio_producto' => 'integer',
        'paga_senial' => 'integer',
    ];
}
