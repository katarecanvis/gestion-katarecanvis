<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CalculadoraPrecios extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'familia',
        'intervalo'
    ];

    protected $casts = [
        'intervalo' => 'array',
    ];

    
}
