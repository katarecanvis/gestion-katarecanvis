<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MaterialKata>
 */
class MaterialKataFactory extends Factory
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
            'articulo' => $faker->sentence(5),
            'descripcion' => $faker->sentence(10),
            'cantidad_aproximada' => $faker->numberBetween(1, 20),
            'usuario_registra' => $faker->email(),
            'confirmado' => $faker->numberBetween(0,  1),
        ];
    }
}
