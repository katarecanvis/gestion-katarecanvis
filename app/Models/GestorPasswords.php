<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class GestorPasswords extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_proveedor',
        'nombre_usuario',
        'password',
        'enlace_proveedor',
        'imagen_proveedor',
    ];
    
    // Encriptar automáticamente al guardar
    protected function password(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => decrypt($value),
            set: fn (string $value) => encrypt($value),
        );
    }
}
