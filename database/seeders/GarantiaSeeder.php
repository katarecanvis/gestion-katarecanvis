<?php

namespace Database\Seeders;

use App\Models\Garantia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GarantiaSeeder extends Seeder
{
      /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Garantia::factory()->count(count: 5)->create();
    }
}
