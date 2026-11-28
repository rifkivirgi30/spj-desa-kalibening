<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove invalid placeholder allocations backfilled from the retired workflow.
        if (Schema::hasTable('tahap_jenis_belanjas')) {
            DB::table('tahap_jenis_belanjas')->where('nominal_realisasi', 0)->delete();
        }

        // Drop children before their parent tables so foreign keys are removed cleanly.
        foreach ([
            'dokumens',
            'foto_dokumentasis',
            'checklist_kegiatans',
            'dokumentasi_kegiatans',
            'kegiatan_jenis_belanja',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        if (Schema::hasTable('kegiatans')) {
            $columns = array_values(array_filter(
                ['status_kegiatan', 'is_archived', 'anggaran_realisasi'],
                fn (string $column): bool => Schema::hasColumn('kegiatans', $column),
            ));

            if ($columns !== []) {
                Schema::table('kegiatans', function (Blueprint $table) use ($columns): void {
                    $table->dropColumn($columns);
                });
            }
        }

        // Make an amount mandatory for new stage allocations instead of silently defaulting to zero.
        if (DB::connection()->getDriverName() === 'mysql' && Schema::hasTable('tahap_jenis_belanjas')) {
            DB::statement('ALTER TABLE tahap_jenis_belanjas MODIFY nominal_realisasi DECIMAL(15,0) NOT NULL');
        }
    }

    public function down(): void
    {
        // Recreate the retired, empty tables so earlier migrations can be rolled back.
        if (!Schema::hasTable('kegiatan_jenis_belanja')) {
            Schema::create('kegiatan_jenis_belanja', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
                $table->foreignId('jenis_belanja_id')->constrained('jenis_belanjas')->restrictOnDelete();
                $table->unique(['kegiatan_id', 'jenis_belanja_id']);
            });
        }
        if (!Schema::hasTable('checklist_kegiatans')) {
            Schema::create('checklist_kegiatans', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('kegiatan_jenis_belanja_id')->constrained('kegiatan_jenis_belanja')->cascadeOnDelete();
                $table->string('nama_dokumen', 255);
            });
        }
        if (!Schema::hasTable('dokumens')) {
            Schema::create('dokumens', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
                $table->foreignId('checklist_kegiatan_id')->nullable()->constrained('checklist_kegiatans')->cascadeOnDelete();
                $table->string('nama_file_original', 255);
                $table->string('storage_path', 255);
            });
        }
        if (!Schema::hasTable('dokumentasi_kegiatans')) {
            Schema::create('dokumentasi_kegiatans', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
                $table->string('nama_tahap', 100);
                $table->date('tanggal');
                $table->unsignedTinyInteger('progress_percentage')->nullable();
                $table->unique(['kegiatan_id', 'nama_tahap']);
            });
        }
        if (!Schema::hasTable('foto_dokumentasis')) {
            Schema::create('foto_dokumentasis', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('dokumentasi_kegiatan_id')->constrained('dokumentasi_kegiatans')->cascadeOnDelete();
                $table->string('nama_file_original', 255);
                $table->string('storage_path', 255);
            });
        }

        if (Schema::hasTable('kegiatans')) {
            Schema::table('kegiatans', function (Blueprint $table): void {
                if (!Schema::hasColumn('kegiatans', 'status_kegiatan')) {
                    $table->string('status_kegiatan', 20)->default('Direncanakan');
                }
                if (!Schema::hasColumn('kegiatans', 'is_archived')) {
                    $table->boolean('is_archived')->default(false);
                }
                if (!Schema::hasColumn('kegiatans', 'anggaran_realisasi')) {
                    $table->decimal('anggaran_realisasi', 15, 0)->nullable();
                }
            });
        }

        if (DB::connection()->getDriverName() === 'mysql' && Schema::hasTable('tahap_jenis_belanjas')) {
            DB::statement('ALTER TABLE tahap_jenis_belanjas MODIFY nominal_realisasi DECIMAL(15,0) NOT NULL DEFAULT 0');
        }

        // Rows and uploaded legacy files removed by up() cannot be restored automatically.
    }
};
