<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach ([
            'dokumen_spj_tahap' => 'dokumen_spj_tahapans_tahap_kegiatan_id_foreign',
            'foto_dokumentasi_tahap' => 'foto_tahap_kegiatans_tahap_kegiatan_id_foreign',
            'realisasi_belanja' => 'realisasi_belanja_tahap_kegiatan_id_foreign',
        ] as $tableName => $foreignKey) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tahap_kegiatan_id')) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropForeign(['tahap_kegiatan_id']));
            }
        }

        foreach ([
            ['dokumen_spj_tahap', 'dokumen_spj_umum'],
            ['foto_dokumentasi_tahap', 'foto_kegiatan'],
            ['realisasi_belanja', 'spj_jenis_belanja'],
            ['tahap_kegiatan', 'tahapan_kegiatan'],
        ] as [$old, $new]) {
            if (Schema::hasTable($old) && ! Schema::hasTable($new)) {
                Schema::rename($old, $new);
            }
        }

        if (Schema::hasColumn('tahapan_kegiatan', 'nomor_tahap')
            && ! Schema::hasColumn('tahapan_kegiatan', 'nomor_tahapan')) {
            Schema::table('tahapan_kegiatan', function (Blueprint $table): void {
                $table->renameColumn('nomor_tahap', 'nomor_tahapan');
            });
        }

        foreach (['dokumen_spj_umum', 'foto_kegiatan', 'spj_jenis_belanja'] as $tableName) {
            if (Schema::hasColumn($tableName, 'tahap_kegiatan_id')
                && ! Schema::hasColumn($tableName, 'tahapan_kegiatan_id')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->renameColumn('tahap_kegiatan_id', 'tahapan_kegiatan_id');
                });
                if (DB::getDriverName() !== 'sqlite') {
                    Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                        $table->foreign('tahapan_kegiatan_id', $tableName.'_tahapan_kegiatan_id_foreign')
                            ->references('id')->on('tahapan_kegiatan')->cascadeOnDelete();
                    });
                }
            }
        }
    }

    public function down(): void
    {
        foreach ([
            'dokumen_spj_umum' => 'dokumen_spj_umum_tahapan_kegiatan_id_foreign',
            'foto_kegiatan' => 'foto_kegiatan_tahapan_kegiatan_id_foreign',
            'spj_jenis_belanja' => 'spj_jenis_belanja_tahapan_kegiatan_id_foreign',
        ] as $tableName => $foreignKey) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tahapan_kegiatan_id')) {
                Schema::table($tableName, fn (Blueprint $table) => $table->dropForeign(['tahapan_kegiatan_id']));
            }
        }

        foreach (['dokumen_spj_umum', 'foto_kegiatan', 'spj_jenis_belanja'] as $tableName) {
            if (Schema::hasColumn($tableName, 'tahapan_kegiatan_id')) {
                Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn('tahapan_kegiatan_id', 'tahap_kegiatan_id'));
            }
        }

        if (Schema::hasColumn('tahapan_kegiatan', 'nomor_tahapan')) {
            Schema::table('tahapan_kegiatan', fn (Blueprint $table) => $table->renameColumn('nomor_tahapan', 'nomor_tahap'));
        }

        foreach ([
            ['tahapan_kegiatan', 'tahap_kegiatan'],
            ['spj_jenis_belanja', 'realisasi_belanja'],
            ['foto_kegiatan', 'foto_dokumentasi_tahap'],
            ['dokumen_spj_umum', 'dokumen_spj_tahap'],
        ] as [$old, $new]) {
            if (Schema::hasTable($old) && ! Schema::hasTable($new)) {
                Schema::rename($old, $new);
            }
        }

        if (DB::getDriverName() !== 'sqlite') {
            foreach ([
            'dokumen_spj_tahap' => 'dokumen_spj_tahapans_tahap_kegiatan_id_foreign',
            'foto_dokumentasi_tahap' => 'foto_tahap_kegiatans_tahap_kegiatan_id_foreign',
            'realisasi_belanja' => 'realisasi_belanja_tahap_kegiatan_id_foreign',
            ] as $tableName => $foreignKey) {
                if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'tahap_kegiatan_id')) {
                    Schema::table($tableName, function (Blueprint $table) use ($foreignKey): void {
                        $table->foreign('tahap_kegiatan_id', $foreignKey)
                            ->references('id')->on('tahap_kegiatan')->cascadeOnDelete();
                    });
                }
            }
        }
    }
};
