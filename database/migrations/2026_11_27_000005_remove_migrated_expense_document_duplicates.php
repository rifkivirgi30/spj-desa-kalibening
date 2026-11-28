<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('realisasi_belanja') || ! Schema::hasTable('dokumen_spj_tahap')) {
            return;
        }

        DB::table('dokumen_spj_tahap')
            ->where('kategori_dokumen', '!=', 'umum')
            ->whereIn('lokasi_penyimpanan', DB::table('realisasi_belanja')
                ->whereNotNull('lokasi_penyimpanan')
                ->select('lokasi_penyimpanan'))
            ->delete();
    }

    public function down(): void
    {
        // The previous migration restores these document rows from realisasi_belanja.
    }
};
