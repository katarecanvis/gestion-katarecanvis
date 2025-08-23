<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Garantia extends Model
{
    use HasFactory;
    protected $table = "garantias";

    protected $fillable = [
        'proveedor' ,        
        'telefono_cliente',       
        'nombre_cliente',        
        'documento_pdf',        
        'imagen_ficha',  
        'estado_garantia',
        'created_at',
        'usuario_registra',
    ];
}
