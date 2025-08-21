<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vale extends Model
{
    use HasFactory;
    protected $fillable = [
        'nombre_cliente',
        'cantidad_inicial',
        'cantidad_actual',
        'telefono',
        'fecha_creacion',
        'fecha_vencimiento',
        'estado_vale',
        'descripcion',
        'codigo_vale',
        'created_at'
    ];

}
