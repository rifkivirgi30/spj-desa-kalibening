<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('perangkat_desa')->index();
            });
        }

        if (!Schema::hasTable('tahap_kegiatans')) Schema::create('tahap_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->unsignedTinyInteger('nomor_tahap');
            $table->date('tanggal')->nullable();
            $table->unsignedTinyInteger('progress_percentage')->nullable();
            $table->timestamps();
            $table->unique(['kegiatan_id', 'nomor_tahap']);
        });

        if (!Schema::hasTable('tahap_jenis_belanjas')) Schema::create('tahap_jenis_belanjas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahap_kegiatan_id')->constrained('tahap_kegiatans')->cascadeOnDelete();
            $table->foreignId('jenis_belanja_id')->constrained('jenis_belanjas')->restrictOnDelete();
            $table->decimal('nominal_realisasi', 15, 0)->default(0);
            $table->timestamps();
            $table->unique(['tahap_kegiatan_id', 'jenis_belanja_id']);
        });

        if (!Schema::hasTable('dokumen_spj_tahapans')) Schema::create('dokumen_spj_tahapans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahap_kegiatan_id')->constrained('tahap_kegiatans')->cascadeOnDelete();
            $table->string('slot_key', 60);
            $table->foreignId('jenis_belanja_id')->nullable()->constrained('jenis_belanjas')->restrictOnDelete();
            $table->string('nama_file_original', 255);
            $table->string('storage_path', 255)->unique();
            $table->unsignedBigInteger('file_size');
            $table->string('status_verifikasi', 30)->default('menunggu_verifikasi');
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();
            $table->unique(['tahap_kegiatan_id', 'slot_key']);
            $table->index(['status_verifikasi', 'tahap_kegiatan_id']);
        });

        if (!Schema::hasTable('riwayat_verifikasi_spj')) Schema::create('riwayat_verifikasi_spj', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokumen_spj_tahapan_id')->constrained('dokumen_spj_tahapans')->cascadeOnDelete();
            $table->string('status_verifikasi', 30);
            $table->text('catatan')->nullable();
            $table->foreignId('diperiksa_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamp('diperiksa_pada');
            $table->index(['dokumen_spj_tahapan_id', 'diperiksa_pada'], 'rv_spj_stage_date_idx');
        });

        if (!Schema::hasIndex('riwayat_verifikasi_spj', 'rv_spj_stage_date_idx')) {
            Schema::table('riwayat_verifikasi_spj', function (Blueprint $table) {
                $table->index(['dokumen_spj_tahapan_id', 'diperiksa_pada'], 'rv_spj_stage_date_idx');
            });
        }

        if (!Schema::hasTable('foto_tahap_kegiatans')) Schema::create('foto_tahap_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tahap_kegiatan_id')->constrained('tahap_kegiatans')->cascadeOnDelete();
            $table->string('nama_file_original', 255);
            $table->string('storage_path', 255)->unique();
            $table->unsignedBigInteger('file_size');
            $table->timestamps();
        });

        // Backfill stage 1 and selected expense types without moving or rewriting legacy files.
        foreach (DB::table('kegiatans')->select('id', 'tanggal_mulai')->orderBy('id')->get() as $kegiatan) {
            $stageId = DB::table('tahap_kegiatans')
                ->where('kegiatan_id', $kegiatan->id)
                ->where('nomor_tahap', 1)
                ->value('id');

            if (!$stageId) {
                $stageId = DB::table('tahap_kegiatans')->insertGetId([
                    'kegiatan_id' => $kegiatan->id,
                    'nomor_tahap' => 1,
                    'tanggal' => $kegiatan->tanggal_mulai,
                    'progress_percentage' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (Schema::hasTable('kegiatan_jenis_belanja')) {
                foreach (DB::table('kegiatan_jenis_belanja')->where('kegiatan_id', $kegiatan->id)->get() as $allocation) {
                    DB::table('tahap_jenis_belanjas')->insertOrIgnore([
                        'tahap_kegiatan_id' => $stageId,
                        'jenis_belanja_id' => $allocation->jenis_belanja_id,
                        'nominal_realisasi' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_tahap_kegiatans');
        Schema::dropIfExists('riwayat_verifikasi_spj');
        Schema::dropIfExists('dokumen_spj_tahapans');
        Schema::dropIfExists('tahap_jenis_belanjas');
        Schema::dropIfExists('tahap_kegiatans');

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};
