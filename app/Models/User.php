<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_perfil',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relación: Un usuario puede registrar muchos pedidos.
     * El campo local es 'email' (de User) y el campo foráneo en Pedido es 'usuario_registra'.
     */
    public function pedidos()
    {
        return $this->hasMany(\App\Models\Pedido::class, 'usuario_registra', 'email');
    }

    /**
     * Relación: Un usuario puede registrar muchas garantias.
     * El campo local es 'email' (de User) y el campo foráneo en Garantia es 'usuario_registra'.
     */
    public function garantia()
    {
        return $this->hasMany(\App\Models\Garantia::class, 'usuario_registra', 'email');
    }

    /**
     * Relación: Un usuario puede registrar muchos abonos.
     * El campo local es 'email' (de User) y el campo foráneo en Abono es 'usuario_registra'.
     */
    public function abono()
    {
        return $this->hasMany(\App\Models\Abono::class, 'usuario_registra', 'email');
    }

    /**
     * Relación: Un usuario puede registrar muchos materiales.
     * El campo local es 'email' (de User) y el campo foráneo en MaterialKata es 'usuario_registra'.
     */
    public function materialkata()
    {
        return $this->hasMany(\App\Models\MaterialKata::class, 'usuario_registra', 'email');
    }

    
}
