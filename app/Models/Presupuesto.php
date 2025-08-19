<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presupuesto extends Model
{
    use HasFactory;

    protected $table = 'presupuestos';

    protected $fillable = [
        'nombre',
        'telefono',
        'matricula',
        'referencias',
    ];

    protected $casts = [
        'referencias' => 'array',
    ];

}
