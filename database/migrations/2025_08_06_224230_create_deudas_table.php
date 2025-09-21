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
        Schema::create('deudas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cliente');
            $table->string('telefono');
            // Importes en céntimos para evitar errores de coma flotante
            $table->unsignedBigInteger('cantidad_inicial');
            $table->unsignedBigInteger('cantidad_actual');
            $table->date('fecha_creacion');
            $table->string('estado_deuda');
            $table->json('productos');
            $table->text('descripcion')->nullable();
            $table->string('usuario_registra');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deudas');
    }
};
