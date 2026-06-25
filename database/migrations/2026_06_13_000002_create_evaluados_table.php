<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('invite_link_id')->constrained('invite_links')->restrictOnDelete();
            $table->string('nombre', 150);
            $table->string('cargo', 150);
            $table->string('area', 150);
            $table->enum('ruta', ['A', 'B']);
            $table->timestamps();

            $table->index('user_id');
            $table->index('invite_link_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluados');
    }
};
