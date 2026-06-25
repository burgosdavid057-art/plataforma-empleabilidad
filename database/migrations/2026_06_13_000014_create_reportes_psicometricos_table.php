<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reporte final con los 10 indicadores.
     * Indicadores 1-2 calculados algorítmicamente.
     * Indicadores 3-10 generados por IA.
     *
     * Scores numéricos: 0-100
     * Scores de riesgo: 0-100 (mayor = mayor riesgo)
     * estado: pending (esperando IA) | processing | completed | failed
     */
    public function up(): void
    {
        Schema::create('reportes_psicometricos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_evaluacion_id')->constrained('sesiones_evaluacion')->cascadeOnDelete();
            $table->foreignId('evaluado_id')->constrained('evaluados')->cascadeOnDelete();

            // --- INDICADOR 1: Score Cognitivo (calculado) ---
            $table->decimal('score_cognitivo', 5, 2)->nullable();            // 0-100

            // --- INDICADOR 2: DISC (calculado) ---
            $table->tinyInteger('disc_score_d')->nullable();
            $table->tinyInteger('disc_score_i')->nullable();
            $table->tinyInteger('disc_score_s')->nullable();
            $table->tinyInteger('disc_score_c')->nullable();
            $table->enum('disc_perfil_dominante', ['D', 'I', 'S', 'C'])->nullable();

            // --- INDICADORES 3-10: Generados por IA ---
            $table->decimal('score_personalidad', 5, 2)->nullable();          // 0-100
            $table->decimal('compatibilidad_cargo', 5, 2)->nullable();        // 0-100
            $table->decimal('compatibilidad_cultural', 5, 2)->nullable();     // 0-100
            $table->decimal('potencial_liderazgo', 5, 2)->nullable();         // 0-100
            $table->decimal('potencial_crecimiento', 5, 2)->nullable();       // 0-100
            $table->decimal('riesgo_rotacion', 5, 2)->nullable();             // 0-100 (mayor = mayor riesgo)
            $table->decimal('riesgo_burnout', 5, 2)->nullable();              // 0-100 (mayor = mayor riesgo)
            $table->longText('reporte_ejecutivo')->nullable();                // narrativo IA

            // --- Meta IA ---
            $table->enum('estado', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->text('error_ia')->nullable();                             // mensaje si falla la IA
            $table->string('modelo_ia', 100)->nullable();                    // ej: "claude-sonnet-4-6"
            $table->unsignedInteger('tokens_usados')->nullable();
            $table->json('payload_ia')->nullable();                          // rasgos + datos enviados a IA
            $table->timestamp('ia_solicitada_at')->nullable();
            $table->timestamp('ia_completada_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique('sesion_evaluacion_id');
            $table->index(['evaluado_id', 'estado']);
            $table->index('estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes_psicometricos');
    }
};
