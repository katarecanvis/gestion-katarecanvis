<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GestorPasswords extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_proveedor',
        'nombre_usuario',
        'password',
        'enlace_proveedor',
    ];
    
    protected $casts = [
        'password' => 'hashed',
    ];

}
