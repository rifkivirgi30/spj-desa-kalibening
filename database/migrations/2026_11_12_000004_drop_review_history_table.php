<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('riwayat_verifikasi_spj');
    }

    public function down(): void
    {
        if (Schema::hasTable('riwayat_verifikasi_spj')) {
            return;
        }

        Schema::create('riwayat_verifikasi_spj', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('dokumen_spj_tahapan_id')->constrained('dokumen_spj_tahapan')->cascadeOnDelete();
            $table->string('status_verifikasi', 30);
            $table->text('catatan')->nullable();
            $table->foreignId('diperiksa_oleh')->constrained('user')->restrictOnDelete();
            $table->timestamp('diperiksa_pada');
            $table->index(['dokumen_spj_tahapan_id', 'diperiksa_pada'], 'rv_spj_stage_date_idx');
        });
    }
};
