<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const POSITIVE_AMOUNT_CHECK = 'chk_tahap_jenis_belanja_nominal_positive';

    public function up(): void
    {
        if (DB::table('tahap_kegiatan')->whereNull('tanggal')->exists()) {
            throw new RuntimeException('Migration dibatalkan: isi tanggal untuk semua tahap sebelum menjadikan kolom tanggal wajib.');
        }

        if (DB::table('tahap_jenis_belanja')->where('nominal_realisasi', '<=', 0)->exists()) {
            throw new RuntimeException('Migration dibatalkan: perbaiki nominal realisasi yang bernilai nol atau negatif terlebih dahulu.');
        }

        if (Schema::hasColumn('dokumen_spj_tahapan', 'diverifikasi_oleh')
            && DB::table('dokumen_spj_tahapan')->whereNotNull('diverifikasi_oleh')->exists()) {
            throw new RuntimeException('Migration dibatalkan: masih ada data pemeriksa. Tinjau data tersebut sebelum menghapus kolom diverifikasi_oleh.');
        }

        Schema::table('tahap_kegiatan', function (Blueprint $table): void {
            $table->date('tanggal')->nullable(false)->change();
        });

        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            $checkExists = DB::table('information_schema.table_constraints')
                ->where('constraint_schema', DB::connection()->getDatabaseName())
                ->where('table_name', 'tahap_jenis_belanja')
                ->where('constraint_name', self::POSITIVE_AMOUNT_CHECK)
                ->where('constraint_type', 'CHECK')
                ->exists();

            if (!$checkExists) {
                DB::statement('ALTER TABLE tahap_jenis_belanja ADD CONSTRAINT '.self::POSITIVE_AMOUNT_CHECK.' CHECK (nominal_realisasi > 0)');
            }
        } elseif ($driver === 'sqlite') {
            DB::statement("CREATE TRIGGER IF NOT EXISTS tahap_jenis_belanja_positive_insert BEFORE INSERT ON tahap_jenis_belanja WHEN NEW.nominal_realisasi <= 0 BEGIN SELECT RAISE(ABORT, 'nominal_realisasi must be greater than zero'); END");
            DB::statement("CREATE TRIGGER IF NOT EXISTS tahap_jenis_belanja_positive_update BEFORE UPDATE OF nominal_realisasi ON tahap_jenis_belanja WHEN NEW.nominal_realisasi <= 0 BEGIN SELECT RAISE(ABORT, 'nominal_realisasi must be greater than zero'); END");
        } else {
            throw new RuntimeException('Database driver ini belum memiliki implementasi constraint nominal realisasi positif.');
        }

        if (Schema::hasColumn('dokumen_spj_tahapan', 'diverifikasi_oleh')) {
            $foreignKeyName = $driver === 'mysql'
                ? DB::table('information_schema.key_column_usage')
                    ->where('constraint_schema', DB::connection()->getDatabaseName())
                    ->where('table_name', 'dokumen_spj_tahapan')
                    ->where('column_name', 'diverifikasi_oleh')
                    ->whereNotNull('referenced_table_name')
                    ->value('constraint_name')
                : null;

            Schema::table('dokumen_spj_tahapan', function (Blueprint $table) use ($foreignKeyName): void {
                $table->dropForeign($foreignKeyName ?: ['diverifikasi_oleh']);
                $table->dropColumn('diverifikasi_oleh');
            });
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE tahap_jenis_belanja DROP CHECK '.self::POSITIVE_AMOUNT_CHECK);
        } elseif ($driver === 'sqlite') {
            DB::statement('DROP TRIGGER IF EXISTS tahap_jenis_belanja_positive_insert');
            DB::statement('DROP TRIGGER IF EXISTS tahap_jenis_belanja_positive_update');
        }

        Schema::table('tahap_kegiatan', function (Blueprint $table): void {
            $table->date('tanggal')->nullable()->change();
        });

        Schema::table('dokumen_spj_tahapan', function (Blueprint $table): void {
            $table->foreignId('diverifikasi_oleh')->nullable()->after('catatan_verifikasi')->constrained('user')->nullOnDelete();
        });
    }
};
