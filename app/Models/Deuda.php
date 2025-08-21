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
        'created_at',
    ];

    protected $casts = [
        'fecha_creacion' => 'date',
        'productos' => 'array',
        'cantidad_inicial' => 'integer',
        'cantidad_actual' => 'integer',
    ];
}
