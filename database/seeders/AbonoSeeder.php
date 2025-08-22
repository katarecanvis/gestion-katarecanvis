<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Abono;
use Illuminate\Support\Facades\Schema;

Schema::disableForeignKeyConstraints();
Abono::truncate();
Schema::enableForeignKeyConstraints();
class AbonoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Abono::factory()->count(25)->create();
    }
}
