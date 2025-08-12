<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

use \App\Models\User;
Schema::disableForeignKeyConstraints();
User::truncate();
Schema::enableForeignKeyConstraints();
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->count(count: 1)->create();

    }
}
