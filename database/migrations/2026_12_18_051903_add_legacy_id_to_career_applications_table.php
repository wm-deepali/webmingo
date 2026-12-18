<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // legacy_id = id of the row in the old site's wm_careers table.
        // Unique, so the import can be re-run safely (only new rows get added).
        Schema::table('career_applications', function (Blueprint $table) {
            $table->unsignedInteger('legacy_id')->nullable()->unique()->after('id');
        });

        // Old CV missing / not allowed => the row is still imported, just without a file.
        DB::statement('ALTER TABLE career_applications MODIFY resume_path VARCHAR(255) NULL');
    }

    public function down(): void
    {
        Schema::table('career_applications', function (Blueprint $table) {
            $table->dropUnique(['legacy_id']);
            $table->dropColumn('legacy_id');
        });

        // resume_path is intentionally left nullable (rows without a CV may exist now).
    }
};