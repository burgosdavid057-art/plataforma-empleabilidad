<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Banco de bloques DISC (8 bloques activos).
     * Cada bloque tiene 4 palabras, cada una asignada a un eje D/I/S/C (oculto al evaluado).
     */
    public function up(): void
    {
        Schema::create('disc_bloques', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('orden'); // 1-8
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['activo', 'orden']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disc_bloques');
    }
};
