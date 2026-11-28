<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bidang_id')
                ->constrained('bidangs')
                ->restrictOnDelete();
            $table->string('nama_kegiatan', 255);
            $table->year('tahun');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->text('deskripsi')->nullable();
            $table->string('status_kegiatan', 20)->default('Direncanakan');
            $table->boolean('is_archived')->default(false);
            $table->decimal('anggaran_awal', 15, 0);
            $table->decimal('anggaran_realisasi', 15, 0)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
