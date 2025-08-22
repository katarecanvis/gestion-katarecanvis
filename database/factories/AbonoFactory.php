<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Abono>
 */
class AbonoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'referencia' => $this->faker->bothify('????-####-###???-?#?#?#'),
            'proveedor' => $this->faker->company(),
            'cantidad' => $this->faker->numberBetween(1,10) ,
            'estado' => $this->faker->numberBetween(0,1),
            'valor_casco' => $this->faker->numberBetween(1000,10000),
            'usuario_registra' => $this->faker->email(),
        ];

    }
}
