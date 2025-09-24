<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Presupuesto;
use Illuminate\Database\Seeder;
use Database\Seeders\DeudaSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\ValeSeeder;
use Database\Seeders\PresupuestoSeeder;
use Database\Seeders\GarantiaSeeder;
use Database\Seeders\AbonoSeeder;
use Database\Seeders\MaterialKataSeeder;
use Database\Seeders\CalculadoraSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([
            // UserSeeder::class,
            CalculadoraSeeder::class,
            // DeudaSeeder::class,
            // PedidoSeeder::class,
            // ValeSeeder::class,
            // PresupuestoSeeder::class,
            // GarantiaSeeder::class,
            // AbonoSeeder::class,
            // MaterialKataSeeder::class,
        ]);
    }
}
