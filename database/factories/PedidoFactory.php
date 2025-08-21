<?php

namespace Database\Factories;

use App\Models\Pedido;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pedido>
 */
class PedidoFactory extends Factory
{
    protected $model = Pedido::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = $this->faker;


        return [
            'proveedor' => $faker->company(),
            'telefono_cliente' => $faker->numerify('6########'),
            'nombre_cliente' => $faker->name(),
            'referencias' => [
                [
                    'nombre' => $faker->sentence(6),
                    'descripcion' => $faker->sentence(25),
                    'cantidad' => $faker->numberBetween(1, 10),
                    'precio' => $faker->numberBetween(2500,  5000),
                ],
                [
                    'nombre' => $faker->sentence(6),
                    'descripcion' => $faker->sentence(25),
                    'cantidad' => $faker->numberBetween(1, 10),
                    'precio' => $faker->numberBetween(2500,  5000),
                ],
            ],
            'usuario_registra' => $faker->email(),
            'precio_final' => $faker->numberBetween(50000, 100000),
            'paga_senial' => $faker->numberBetween(25000,  50000),
            'confirmado' => $faker->boolean(),
            'created_at' => $faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d H:i:s'),

        ];
    }
}

