<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Las 4 opciones (A/B/C/D) de cada situación.
     * rasgo_personalidad: string que se envía a la IA para el reporte
     * (ej: "Liderazgo Asertivo y Cohesión de Equipo")
     */
    public function up(): void
    {
        Schema::create('situacional_opciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('situacional_situacion_id')->constrained('situacional_situaciones')->cascadeOnDelete();
            $table->enum('clave', ['A', 'B', 'C', 'D']);
            $table->text('descripcion');
            $table->string('rasgo_personalidad', 300); // enviado a IA
            $table->timestamps();

            $table->unique(['situacional_situacion_id', 'clave']);
            $table->index('situacional_situacion_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('situacional_opciones');
    }
};
