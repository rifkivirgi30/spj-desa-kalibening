<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('kegiatan', 'spj_selesai')) {
            Schema::table('kegiatan', function (Blueprint $table) {
                $table->boolean('spj_selesai')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('kegiatan', 'spj_selesai')) {
            Schema::table('kegiatan', function (Blueprint $table) {
                $table->dropColumn('spj_selesai');
            });
        }
    }
};
