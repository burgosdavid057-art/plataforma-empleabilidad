<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Las 4 palabras de cada bloque DISC.
     * El eje es oculto para el evaluado; se usa para calcular el score.
     */
    public function up(): void
    {
        Schema::create('disc_palabras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disc_bloque_id')->constrained('disc_bloques')->cascadeOnDelete();
            $table->string('palabra', 100);
            $table->enum('eje', ['D', 'I', 'S', 'C']); // oculto al evaluado
            $table->unsignedTinyInteger('posicion'); // 1-4 dentro del bloque
            $table->timestamps();

            $table->unique(['disc_bloque_id', 'posicion']);
            $table->index('disc_bloque_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disc_palabras');
    }
};
