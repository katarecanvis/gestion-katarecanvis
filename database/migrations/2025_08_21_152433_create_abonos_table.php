<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('abonos', function (Blueprint $table) {
            $table->id();
            $table->string('referencia');
            $table->string('proveedor');
            $table->integer('cantidad');
            $table->integer('estado')->default(0)->comment('[0 = pendiente, 1 = confirmada]');
            $table->integer('valor_casco')->nullable();
            $table->string('usuario_registra');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abonos');
    }
};
