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
        Schema::create('garantias', function (Blueprint $table) {
            $table->id();
            $table->string('proveedor');
            $table->string('telefono_cliente');
            $table->string('nombre_cliente');
            $table->string('referencia');
            $table->string('documento_pdf')->nullable();
            $table->string('imagen_ficha')->nullable();
            $table->string('estado_garantia')->comment('[pendiente-completada-rechazada]');
            $table->string('usuario_registra');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('garantias');
    }
};
