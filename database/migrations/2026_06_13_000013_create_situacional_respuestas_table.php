<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Respuesta del evaluado a cada situación de la Fase 3.
     * Se guarda la opción elegida y su rasgo_personalidad para enviar a IA.
     */
    public function up(): void
    {
        Schema::create('situacional_respuestas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sesion_evaluacion_id')->constrained('sesiones_evaluacion')->cascadeOnDelete();
            $table->foreignId('situacional_situacion_id')->constrained('situacional_situaciones')->restrictOnDelete();
            $table->foreignId('situacional_opcion_id')->constrained('situacional_opciones')->restrictOnDelete();
            $table->string('rasgo_personalidad_snapshot', 300); // copia del rasgo al momento de responder
            $table->timestamp('respondida_at')->nullable();
            $table->timestamps();

            $table->unique(['sesion_evaluacion_id', 'situacional_situacion_id']);
            $table->index('sesion_evaluacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('situacional_respuestas');
    }
};
