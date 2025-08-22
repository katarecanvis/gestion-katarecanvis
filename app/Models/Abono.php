<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abono extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'referencia',     
        'proveedor',     
        'cantidad',
        'estado',
        'valor_casco',
        'usuario_registra',
    ];
}
