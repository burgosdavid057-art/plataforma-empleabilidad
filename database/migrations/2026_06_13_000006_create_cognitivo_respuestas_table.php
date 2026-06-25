<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Respuesta individual de cada pregunta cognitiva por evaluado.
     * Se guarda en tiempo real conforme el usuario responde.
     */
    public function up(): void
    {
        Schema::create('cognitivo_respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cognitivo_sesion_id')->constrained('cognitivo_sesiones')->cascadeOnDelete();
            $table->foreignId('cognitivo_pregunta_id')->constrained('cognitivo_preguntas')->restrictOnDelete();
            $table->enum('respuesta_elegida', ['A', 'B', 'C', 'D'])->nullable(); // null = sin responder
            $table->boolean('es_correcta')->nullable();
            $table->unsignedSmallInteger('tiempo_respuesta_segundos')->nullable(); // tiempo en responder esa pregunta
            $table->timestamp('respondida_at')->nullable();
            $table->timestamps();

            $table->unique(['cognitivo_sesion_id', 'cognitivo_pregunta_id']);
            $table->index('cognitivo_sesion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cognitivo_respuestas');
    }
};
