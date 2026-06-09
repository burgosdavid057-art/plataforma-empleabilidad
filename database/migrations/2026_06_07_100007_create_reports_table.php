<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_evaluation_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('overall_score', 5, 2)->default(0);
            $table->json('competency_scores')->nullable();
            $table->json('strengths')->nullable();
            $table->json('improvement_areas')->nullable();
            $table->json('recommendations')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
