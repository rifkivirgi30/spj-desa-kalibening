<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kegiatan', function (Blueprint $table): void {
            $table->unique(['nama_kegiatan', 'tahun'], 'kegiatan_nama_tahun_unique');
        });
    }

    public function down(): void
    {
        Schema::table('kegiatan', function (Blueprint $table): void {
            $table->dropUnique('kegiatan_nama_tahun_unique');
        });
    }
};
