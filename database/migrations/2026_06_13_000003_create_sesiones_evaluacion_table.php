<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sesiones_evaluacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluado_id')->constrained('evaluados')->cascadeOnDelete();
            $table->enum('estado', ['pendiente', 'fase_1', 'fase_2', 'fase_3', 'completada', 'abandonada'])
                  ->default('pendiente');
            $table->enum('fase_actual', ['1', '2', '3'])->nullable();
            $table->timestamp('iniciada_at')->nullable();
            $table->timestamp('completada_at')->nullable();
            $table->timestamps();

            $table->index(['evaluado_id', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones_evaluacion');
    }
};
