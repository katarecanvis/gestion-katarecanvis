<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CalculadoraPrecios;

class CalculadoraSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        CalculadoraPrecios::create(
[
                'familia' => 'Kit Embrague + Bimasa',
                'intervalo' => [
                    [50, 60]
                ],
            ]
        );

        CalculadoraPrecios::create(
[
                'familia' => 'Pastilla de frenos',
                'intervalo' => [
                    [15, 20]
                ],
            ],
        );

        CalculadoraPrecios::create(
[
                'familia' => 'Amortiguadores',
                'intervalo' => [
                    [30, 40]
                ],
            ],
        );
    }
}
