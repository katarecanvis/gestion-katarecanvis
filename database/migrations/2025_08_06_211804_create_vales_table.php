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
        Schema::create('vales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cliente');
            $table->decimal('cantidad_inicial');
            $table->decimal('cantidad_actual');
            $table->string('telefono');
            $table->date('fecha_creacion');
            $table->date('fecha_vencimiento');
            $table->string('estado_vale');
            $table->text('descripcion')->nullable();
            $table->string('codigo_vale')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vales');
    }
};
