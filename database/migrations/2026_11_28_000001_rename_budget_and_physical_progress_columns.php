<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('kegiatan')
            && Schema::hasColumn('kegiatan', 'anggaran_awal')
            && ! Schema::hasColumn('kegiatan', 'pagu_anggaran')) {
            Schema::table('kegiatan', function ($table): void {
                $table->renameColumn('anggaran_awal', 'pagu_anggaran');
            });
        }

        if (Schema::hasTable('tahapan_kegiatan')
            && Schema::hasColumn('tahapan_kegiatan', 'progress_percentage')
            && ! Schema::hasColumn('tahapan_kegiatan', 'progres_fisik')) {
            Schema::table('tahapan_kegiatan', function ($table): void {
                $table->renameColumn('progress_percentage', 'progres_fisik');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tahapan_kegiatan')
            && Schema::hasColumn('tahapan_kegiatan', 'progres_fisik')
            && ! Schema::hasColumn('tahapan_kegiatan', 'progress_percentage')) {
            Schema::table('tahapan_kegiatan', function ($table): void {
                $table->renameColumn('progres_fisik', 'progress_percentage');
            });
        }

        if (Schema::hasTable('kegiatan')
            && Schema::hasColumn('kegiatan', 'pagu_anggaran')
            && ! Schema::hasColumn('kegiatan', 'anggaran_awal')) {
            Schema::table('kegiatan', function ($table): void {
                $table->renameColumn('pagu_anggaran', 'anggaran_awal');
            });
        }
    }
};
