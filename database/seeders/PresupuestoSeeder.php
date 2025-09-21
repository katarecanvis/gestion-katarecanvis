<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use \App\Models\Presupuesto;
Schema::disableForeignKeyConstraints();
Presupuesto::truncate();
Schema::enableForeignKeyConstraints();

class PresupuestoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Presupuesto::factory()->count(count: 25)->create();

    }
}
