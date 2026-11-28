<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('realisasi_belanja')) {
            Schema::create('realisasi_belanja', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tahap_kegiatan_id')->constrained('tahap_kegiatan')->cascadeOnDelete();
            $table->foreignId('jenis_belanja_id')->constrained('jenis_belanja')->restrictOnDelete();
            $table->decimal('nominal_realisasi', 15, 0);
            $table->string('nama_file', 255)->nullable();
            $table->string('lokasi_penyimpanan', 255)->nullable()->unique();
            $table->unsignedBigInteger('ukuran_file')->nullable();
            $table->string('status_verifikasi', 30)->default('menunggu_verifikasi');
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->unique(['tahap_kegiatan_id', 'jenis_belanja_id'], 'realisasi_belanja_tahap_jenis_unique');
            $table->index(['status_verifikasi', 'tahap_kegiatan_id'], 'realisasi_belanja_status_tahap_index');
            });
        }

        DB::table('jenis_belanja_tahap as alokasi')
            ->leftJoin('dokumen_spj_tahap as berkas', 'berkas.jenis_belanja_tahap_id', '=', 'alokasi.id')
            ->select([
                'alokasi.id',
                'alokasi.tahap_kegiatan_id',
                'alokasi.jenis_belanja_id',
                'alokasi.nominal_realisasi',
                'berkas.nama_file',
                'berkas.lokasi_penyimpanan',
                'berkas.ukuran_file',
                'berkas.status_verifikasi',
                'berkas.catatan_verifikasi',
                'berkas.diverifikasi_pada',
            ])
            ->orderBy('alokasi.id')
            ->chunk(200, function ($rows): void {
                foreach ($rows as $row) {
                    DB::table('realisasi_belanja')->updateOrInsert(['id' => $row->id], [
                        'id' => $row->id,
                        'tahap_kegiatan_id' => $row->tahap_kegiatan_id,
                        'jenis_belanja_id' => $row->jenis_belanja_id,
                        'nominal_realisasi' => $row->nominal_realisasi,
                        'nama_file' => $row->nama_file,
                        'lokasi_penyimpanan' => $row->lokasi_penyimpanan,
                        'ukuran_file' => $row->ukuran_file,
                        'status_verifikasi' => $row->status_verifikasi ?? 'menunggu_verifikasi',
                        'catatan_verifikasi' => $row->catatan_verifikasi,
                        'diverifikasi_pada' => $row->diverifikasi_pada,
                    ]);
                }
            });

        DB::table('dokumen_spj_tahap')
            ->whereNotNull('jenis_belanja_tahap_id')
            ->delete();

        Schema::table('dokumen_spj_tahap', function (Blueprint $table): void {
            $table->dropForeign(['jenis_belanja_tahap_id']);
            $table->dropUnique('dokumen_spj_tahap_jenis_tahap_unique');
            $table->dropColumn('jenis_belanja_tahap_id');
        });

        Schema::dropIfExists('jenis_belanja_tahap');
    }

    public function down(): void
    {
        if (Schema::hasTable('jenis_belanja_tahap')) {
            return;
        }

        Schema::create('jenis_belanja_tahap', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tahap_kegiatan_id')->constrained('tahap_kegiatan')->cascadeOnDelete();
            $table->foreignId('jenis_belanja_id')->constrained('jenis_belanja')->restrictOnDelete();
            $table->decimal('nominal_realisasi', 15, 0);
            $table->unique(['tahap_kegiatan_id', 'jenis_belanja_id']);
        });

        DB::table('realisasi_belanja')->orderBy('id')->chunk(200, function ($rows): void {
            foreach ($rows as $row) {
                DB::table('jenis_belanja_tahap')->insert([
                    'id' => $row->id,
                    'tahap_kegiatan_id' => $row->tahap_kegiatan_id,
                    'jenis_belanja_id' => $row->jenis_belanja_id,
                    'nominal_realisasi' => $row->nominal_realisasi,
                ]);
            }
        });

        Schema::table('dokumen_spj_tahap', function (Blueprint $table): void {
            $table->foreignId('jenis_belanja_tahap_id')->nullable()->after('tahap_kegiatan_id')
                ->constrained('jenis_belanja_tahap')->cascadeOnDelete();
            $table->unique('jenis_belanja_tahap_id', 'dokumen_spj_tahap_jenis_tahap_unique');
        });

        DB::table('realisasi_belanja')->whereNotNull('nama_file')->orderBy('id')->chunk(200, function ($rows): void {
            foreach ($rows as $row) {
                DB::table('dokumen_spj_tahap')->insert([
                    'tahap_kegiatan_id' => $row->tahap_kegiatan_id,
                    'jenis_belanja_tahap_id' => $row->id,
                    'kategori_dokumen' => 'jenis-belanja-'.$row->id,
                    'nama_file' => $row->nama_file,
                    'lokasi_penyimpanan' => $row->lokasi_penyimpanan,
                    'ukuran_file' => $row->ukuran_file,
                    'status_verifikasi' => $row->status_verifikasi,
                    'catatan_verifikasi' => $row->catatan_verifikasi,
                    'diverifikasi_pada' => $row->diverifikasi_pada,
                ]);
            }
        });

        Schema::dropIfExists('realisasi_belanja');
    }
};
