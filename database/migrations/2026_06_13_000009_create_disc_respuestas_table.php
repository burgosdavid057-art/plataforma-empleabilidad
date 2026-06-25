<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Respuestas DISC del evaluado por bloque.
     * mas_id: palabra marcada con + (más parecido)
     * menos_id: palabra marcada con - (menos parecido)
     * El score se calcula: +1 al eje del mas_id, -1 al eje del menos_id
     */
    public function up(): void
    {
        Schema::create('disc_respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_evaluacion_id')->constrained('sesiones_evaluacion')->cascadeOnDelete();
            $table->foreignId('disc_bloque_id')->constrained('disc_bloques')->restrictOnDelete();
            $table->foreignId('mas_id')->nullable()->constrained('disc_palabras')->restrictOnDelete();    // palabra marcada +
            $table->foreignId('menos_id')->nullable()->constrained('disc_palabras')->restrictOnDelete(); // palabra marcada -
            $table->timestamp('respondida_at')->nullable();
            $table->timestamps();

            $table->unique(['sesion_evaluacion_id', 'disc_bloque_id']);
            $table->index('sesion_evaluacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disc_respuestas');
    }
};
