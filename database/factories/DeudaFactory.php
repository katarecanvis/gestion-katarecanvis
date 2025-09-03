<?php

namespace Database\Factories;

use App\Models\Deuda;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Arr;

/**
 * @extends Factory<\App\Models\Deuda>
 */
class DeudaFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<\App\Models\Deuda>
     */
    protected $model = Deuda::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $faker = $this->faker;

        $numProducts = $faker->numberBetween(1, 5);
        $productos = [];
        $totalInicialCents = 0; // céntimos

        for ($i = 0; $i < $numProducts; $i++) {
            $cantidad = $faker->numberBetween(1, 4);
            // Precios en céntimos
            $precioUnitarioCents = (int) round($faker->numberBetween(500, 15000)); // 5,00€ a 150,00€
            $subtotalCents = $cantidad * $precioUnitarioCents;

            $productos[] = [
                'producto' => $faker->words(3, true),
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitarioCents,
                'subtotal' => $subtotalCents,
                'estado_producto' => Arr::random(['pagado', 'impagado']),
            ];

            $totalInicialCents += $subtotalCents;
        }

        // Pagos en céntimos y saldo actual
        $pagadoCents = $faker->numberBetween(0, $totalInicialCents);
        $cantidadActualCents = max(0, $totalInicialCents - $pagadoCents);
        $fechaCreacion = $faker->dateTimeBetween('-90 days', 'now');

        $estado = $cantidadActualCents <= 0
            ? 'pagada'
            : Arr::random(['activa', 'pendiente', 'vencida']);

        return [
            'nombre_cliente' => $faker->name(),
            'telefono' => $faker->numerify('6########'),
            'cantidad_inicial' => $totalInicialCents,
            'cantidad_actual' => $cantidadActualCents,
            'fecha_creacion' => $fechaCreacion->format('Y-m-d'),
            'estado_deuda' => $estado,
            'productos' => $productos,
            'descripcion' => $faker->optional()->sentence(),
            'usuario_registra' => $faker->email(),
            'created_at' => $faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d H:i:s'),
        ];
    }
}

