<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Ramsey\Uuid\Uuid;

class Pedido extends Model
{
    use HasFactory;

    protected $table = 'pedidos';

    protected $appends = ['puede_eliminar'];

    protected $fillable = [
        'proveedor',
        'tienda',
        'telefono_cliente',
        'nombre_cliente',
        'referencias',
        'precio_final',
        'paga_senial',
        'usuario_registra',
        'created_at'
    ];

    
    protected $casts = [
        'referencias' => 'array',
        'precio_final' => 'integer',
        'paga_senial' => 'integer',
        'confirmado' => 'integer',
        'recibido_almacen_at' => 'datetime',
        'recibido_tienda_at' => 'datetime',
    ];

    public const TIENDAS = ['VILAFRANCA', 'VENDRELL', 'TARRAGONA', 'IGUALADA', 'LOGISTICA'];

    public function getReferenciasAttribute($value): ?array
    {
        $lineas = $this->castAttribute('referencias', $value);
        if ($lineas['confirmacion_previa'] ?? false) {
            $lineas = $lineas['lineas'];
        }

        foreach ($lineas ?? [] as $posicion => $linea) {
            // Older rows have no identity to reuse. This provisional ID is saved on the first line write.
            $lineas[$posicion]['linea_id'] ??= Uuid::uuid5(Uuid::NAMESPACE_OID, "pedido:{$this->id}:{$posicion}")->toString();
        }

        return $lineas === null ? null : array_values($lineas);
    }

    public function setReferenciasAttribute(?array $lineas): void
    {
        $valor = $this->tieneConfirmacionPrevia()
            ? ['confirmacion_previa' => true, 'lineas' => $lineas]
            : $lineas;
        $this->attributes['referencias'] = $valor === null ? null : $this->castAttributeAsJson('referencias', $valor);
    }

    private function tieneConfirmacionPrevia(): bool
    {
        $datos = $this->castAttribute('referencias', $this->attributes['referencias'] ?? null);

        return ($datos['confirmacion_previa'] ?? false) === true;
    }

    public function recepcionCompleta(): bool
    {
        $lineas = $this->referencias ?? [];

        return $lineas !== [] && collect($lineas)->every(
            fn (array $linea) => (int) ($linea['cantidad'] ?? 0) > 0
                && ($linea['cantidad_recibida'] ?? 0) === (int) $linea['cantidad']
        );
    }

    public function getPuedeEliminarAttribute(): bool
    {
        return (int) $this->confirmado === 0 && ! $this->recibido_almacen_at && ! $this->recibido_tienda_at
            && ! $this->tieneConfirmacionPrevia() && ! $this->tieneRecepciones();
    }

    private function tieneRecepciones(): bool
    {
        foreach ($this->referencias ?? [] as $linea) {
            if (self::lineaTieneRecepcion($linea)) {
                return true;
            }
        }

        return false;
    }

    public static function lineaTieneRecepcion(array $linea): bool
    {
        return ! empty($linea['cantidad_recibida']) || ! empty($linea['historial_recepcion'])
            || ! empty($linea['fecha_recepcion']) || ! empty($linea['usuario_recepcion']);
    }

    public function conservarConfirmacionPrevia(): void
    {
        if (! $this->tieneRecepciones() && ! $this->tieneConfirmacionPrevia()) {
            // Un pedido antiguo puede perder su única evidencia de confirmación al volver a pendiente.
            $datos = $this->castAttribute('referencias', $this->attributes['referencias'] ?? null);
            $this->attributes['referencias'] = $this->castAttributeAsJson('referencias', [
                'confirmacion_previa' => true,
                'lineas' => $datos,
            ]);
        }
    }

    public static function versionRecepcion(array $linea): int
    {
        return $linea['version_recepcion'] ?? count($linea['historial_recepcion'] ?? []);
    }

    /**
     * Relación: Un usuario puede registrar muchos pedidos.
     * El campo local es 'usuario_registra' (email del usuario que registra el pedido)
     * El campo foráneo es 'email' en la tabla/modelo User.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'usuario_registra', 'email');
    }
}
