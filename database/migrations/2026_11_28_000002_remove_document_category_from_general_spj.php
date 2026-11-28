<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const OLD_UNIQUE_INDEX = 'dokumen_spj_tahapans_tahap_kegiatan_id_slot_key_unique';

    private const NEW_UNIQUE_INDEX = 'dokumen_spj_umum_tahapan_kegiatan_id_unique';

    public function up(): void
    {
        if (! Schema::hasTable('dokumen_spj_umum') || ! Schema::hasColumn('dokumen_spj_umum', 'kategori_dokumen')) {
            return;
        }

        if (DB::table('dokumen_spj_umum')->where('kategori_dokumen', '<>', 'umum')->exists()) {
            throw new \RuntimeException('Kategori dokumen masih memiliki data selain umum; pindahkan data tersebut sebelum menghapus kolom.');
        }

        // Keep the foreign key supported by an index while replacing the
        // composite unique key with one row per stage.
        Schema::table('dokumen_spj_umum', function (Blueprint $table): void {
            $table->unique('tahapan_kegiatan_id', self::NEW_UNIQUE_INDEX);
        });

        Schema::table('dokumen_spj_umum', function (Blueprint $table): void {
            $table->dropUnique(self::OLD_UNIQUE_INDEX);
            $table->dropColumn('kategori_dokumen');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('dokumen_spj_umum') || Schema::hasColumn('dokumen_spj_umum', 'kategori_dokumen')) {
            return;
        }

        Schema::table('dokumen_spj_umum', function (Blueprint $table): void {
            $table->string('kategori_dokumen', 60)->default('umum')->after('tahapan_kegiatan_id');
            $table->unique(['tahapan_kegiatan_id', 'kategori_dokumen'], self::OLD_UNIQUE_INDEX);
        });

        Schema::table('dokumen_spj_umum', function (Blueprint $table): void {
            $table->dropUnique(self::NEW_UNIQUE_INDEX);
        });
    }
};
