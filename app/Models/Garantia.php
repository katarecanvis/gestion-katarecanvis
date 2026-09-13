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
        'referencia',
        'tienda',
        'usuario_registra',
    ];

    /**
     * Relación: Un usuario puede registrar muchas garantias.
     * El campo local es 'usuario_registra' (email del usuario que registra la garantias)
     * El campo foráneo es 'email' en la tabla/modelo User.
    */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_registra', 'email');
    }

}
