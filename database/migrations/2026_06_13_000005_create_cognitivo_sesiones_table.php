<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Registro de la sesión cronometrada de Fase 1 por evaluado.
     * Guarda tiempos de inicio/fin y score calculado.
     */
    public function up(): void
    {
        Schema::create('cognitivo_sesiones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_evaluacion_id')->constrained('sesiones_evaluacion')->cascadeOnDelete();
            $table->timestamp('iniciada_at');
            $table->timestamp('finalizada_at')->nullable();
            $table->unsignedSmallInteger('segundos_usados')->nullable(); // max 360 (6 min)
            $table->boolean('tiempo_agotado')->default(false);
            $table->unsignedTinyInteger('correctas')->nullable();       // 0-12
            $table->decimal('score', 5, 2)->nullable();                 // 0.00 - 100.00
            $table->timestamps();

            $table->unique('sesion_evaluacion_id');
            $table->index('sesion_evaluacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cognitivo_sesiones');
    }
};
