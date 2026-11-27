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
        'foto_albaran',
        'tienda',
    ];

    protected $hidden = ['foto_albaran'];

    /**
     * Relación: Un usuario puede registrar muchos abonos.
     * El campo local es 'usuario_registra' (email del usuario que registra el pedido)
     * El campo foráneo es 'email' en la tabla/modelo User.
    */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_registra', 'email');
    }
}

