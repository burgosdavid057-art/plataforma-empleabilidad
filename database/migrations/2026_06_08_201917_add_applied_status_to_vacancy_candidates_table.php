<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL no soporta modificar ENUMs directamente con Blueprint,
        // así que usamos ALTER TABLE para ampliar los valores
        DB::statement("ALTER TABLE vacancy_candidates MODIFY COLUMN status ENUM('applied','saved','contacted','rejected') NOT NULL DEFAULT 'applied'");

        Schema::table('vacancy_candidates', function (Blueprint $table) {
            $table->text('cover_letter')->nullable()->after('notes');
            $table->timestamp('applied_at')->nullable()->after('cover_letter');
        });
    }

    public function down(): void
    {
        Schema::table('vacancy_candidates', function (Blueprint $table) {
            $table->dropColumn(['cover_letter', 'applied_at']);
        });
        DB::statement("ALTER TABLE vacancy_candidates MODIFY COLUMN status ENUM('saved','contacted','rejected') NOT NULL DEFAULT 'saved'");
    }
};
