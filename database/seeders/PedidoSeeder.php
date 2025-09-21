<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use \App\Models\Pedido;
Schema::disableForeignKeyConstraints();
Pedido::truncate();
Schema::enableForeignKeyConstraints();

class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pedido::factory()->count(count: 25)->create();

    }
}
