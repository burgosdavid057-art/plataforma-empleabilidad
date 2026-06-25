<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: ampliar el ENUM para incluir 'applied'. SQLite no usa ENUM (acepta cualquier string).
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vacancy_candidates MODIFY COLUMN status ENUM('applied','saved','contacted','rejected') NOT NULL DEFAULT 'applied'");
        }

        Schema::table('vacancy_candidates', function (Blueprint $table) {
            if (! Schema::hasColumn('vacancy_candidates', 'cover_letter')) {
                $table->text('cover_letter')->nullable()->after('notes');
            }
            if (! Schema::hasColumn('vacancy_candidates', 'applied_at')) {
                $table->timestamp('applied_at')->nullable()->after('cover_letter');
            }
        });
    }

    public function down(): void
    {
        Schema::table('vacancy_candidates', function (Blueprint $table) {
            $table->dropColumn(array_filter(['cover_letter', 'applied_at'], fn($c) => Schema::hasColumn('vacancy_candidates', $c)));
        });
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vacancy_candidates MODIFY COLUMN status ENUM('saved','contacted','rejected') NOT NULL DEFAULT 'saved'");
        }
    }
};
