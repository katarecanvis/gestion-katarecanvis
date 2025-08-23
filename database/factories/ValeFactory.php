<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Vale;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vale>
 */
class ValeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = $this->faker;

        return [
            'nombre_cliente' => $faker->name(),
            // 'cantidad_inicial' => $faker->randomFloat(2, 10, 1000),
            // 'cantidad_actual' => $faker->randomFloat(2, 0, 1000),
            'cantidad_inicial' => $faker->numberBetween(1000,  10000),
            'cantidad_actual' => $faker->numberBetween(1000,  10000),
            'telefono' => $faker->numerify('6########'),
            'fecha_creacion' => $faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'fecha_vencimiento' => $faker->dateTimeBetween('now', '+1 year')->format('Y-m-d'),
            'estado_vale' => $faker->randomElement(['activo', 'usado', 'vencido']),
            'descripcion' => $faker->sentence(),
            'codigo_vale' => $faker->unique()->bothify('???-#######'),
            'created_at' => $faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d H:i:s'),
        ];
    }
}
