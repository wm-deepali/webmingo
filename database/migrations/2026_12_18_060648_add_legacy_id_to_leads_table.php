<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $t) {
            $t->unsignedBigInteger('legacy_id')->nullable()->unique()->after('id'); // old CRM wm_service_web_enquiries.id
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $t) {
            $t->dropUnique(['legacy_id']);
            $t->dropColumn('legacy_id');
        });
    }
};