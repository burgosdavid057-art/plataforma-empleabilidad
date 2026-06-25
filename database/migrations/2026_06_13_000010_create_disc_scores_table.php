<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Score DISC calculado por sesion (una vez completada la Fase 2).
     * score_d, score_i, score_s, score_c: suma de +1/-1 por bloque.
     * perfil_dominante: eje con mayor puntaje positivo.
     */
    public function up(): void
    {
        Schema::create('disc_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_evaluacion_id')->constrained('sesiones_evaluacion')->cascadeOnDelete();
            $table->tinyInteger('score_d')->default(0); // puede ser negativo
            $table->tinyInteger('score_i')->default(0);
            $table->tinyInteger('score_s')->default(0);
            $table->tinyInteger('score_c')->default(0);
            $table->enum('perfil_dominante', ['D', 'I', 'S', 'C']);
            $table->string('perfil_secundario', 10)->nullable(); // ej: "DI", "SC"
            $table->timestamps();

            $table->unique('sesion_evaluacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disc_scores');
    }
};
