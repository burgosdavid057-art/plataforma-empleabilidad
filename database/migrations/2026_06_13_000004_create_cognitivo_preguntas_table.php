<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Banco de preguntas cognitivas (12 preguntas activas, opción múltiple A/B/C/D).
     * Esta tabla es de configuración/seed, no por evaluado.
     */
    public function up(): void
    {
        Schema::create('cognitivo_preguntas', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('orden'); // 1-12
            $table->text('enunciado');
            $table->string('opcion_a', 500);
            $table->string('opcion_b', 500);
            $table->string('opcion_c', 500);
            $table->string('opcion_d', 500);
            $table->enum('respuesta_correcta', ['A', 'B', 'C', 'D']);
            $table->boolean('activa')->default(true);
            $table->timestamps();

            $table->index(['activa', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cognitivo_preguntas');
    }
};
