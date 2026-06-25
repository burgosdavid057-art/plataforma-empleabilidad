<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Banco de situaciones para Fase 3 (4 situaciones activas).
     * Cada situación describe un escenario laboral.
     */
    public function up(): void
    {
        Schema::create('situacional_situaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('orden'); // 1-4
            $table->text('enunciado');
            $table->boolean('activa')->default(true);
            $table->timestamps();

            $table->index(['activa', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('situacional_situaciones');
    }
};
