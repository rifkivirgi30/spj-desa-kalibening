<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tahap_kegiatan', 'kades_sudah_memutuskan')) {
            Schema::table('tahap_kegiatan', function (Blueprint $table): void {
                $table->boolean('kades_sudah_memutuskan')->default(false);
            });
        }

        DB::table('tahap_kegiatan')
            ->whereIn('status_persetujuan_kades', ['disetujui', 'perlu_perbaikan'])
            ->update(['kades_sudah_memutuskan' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('tahap_kegiatan', 'kades_sudah_memutuskan')) {
            Schema::table('tahap_kegiatan', function (Blueprint $table): void {
                $table->dropColumn('kades_sudah_memutuskan');
            });
        }
    }
};
