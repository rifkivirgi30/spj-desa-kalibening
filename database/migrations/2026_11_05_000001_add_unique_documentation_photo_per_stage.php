<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foto_dokumentasis', function (Blueprint $table) {
            $table->unique('dokumentasi_kegiatan_id', 'foto_dokumentasis_one_per_stage_unique');
        });
    }

    public function down(): void
    {
        Schema::table('foto_dokumentasis', function (Blueprint $table) {
            $table->dropUnique('foto_dokumentasis_one_per_stage_unique');
        });
    }
};
