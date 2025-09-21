<?php

namespace Database\Seeders;

use App\Models\MaterialKata;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MaterialKataSeeder extends Seeder
{
    /**
     * Run the database seeds.
    */
    public function run(): void
    {
        MaterialKata::factory()->count( 25)->create();
    }
}
