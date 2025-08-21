<?php

namespace Database\Factories;

use App\Models\Presupuesto;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Presupuesto>
 */
class PresupuestoFactory extends Factory
{
  
    protected $model = Presupuesto::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = $this->faker;
        $numReferencias = 5;
        $referencias = [];
        for ($i = 0; $i < $numReferencias; $i++) {
            $referencias[] = [
                // 'referencia' => Str::random(10),
                'referencia' => strtoupper($faker->bothify('???-####-####-####')),
                'observaciones' => $faker->words(6, true),
                // 'observaciones' => $faker->sentence(6),
            ];
        }
        // return $refetencias;
        return [
            'nombre' => $faker->name(),
            'telefono' => $faker->numerify('6########'),
            // 'matricula' => $faker->word(),
            'matricula' => strtoupper($faker->bothify('???-####')),
            'referencias' => $referencias,
            'created_at' => $faker->dateTimeBetween('2025-01-01', '2025-12-31')->format('Y-m-d H:i:s'),

        ];
    }
}
