<?php

namespace Database\Seeders;

use App\Models\Deuda;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

Schema::disableForeignKeyConstraints();
Deuda::truncate();
Schema::enableForeignKeyConstraints();

class DeudaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Deuda::factory()->count(25)->create();

    }
}

