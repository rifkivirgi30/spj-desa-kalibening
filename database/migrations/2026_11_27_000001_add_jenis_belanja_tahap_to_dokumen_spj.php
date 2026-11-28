<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('dokumen_spj_tahap', 'jenis_belanja_tahap_id')) {
            Schema::table('dokumen_spj_tahap', function (Blueprint $table): void {
                $table->foreignId('jenis_belanja_tahap_id')
                    ->nullable()
                    ->after('tahap_kegiatan_id')
                    ->constrained('jenis_belanja_tahap')
                    ->cascadeOnDelete();
                $table->unique('jenis_belanja_tahap_id', 'dokumen_spj_tahap_jenis_tahap_unique');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('dokumen_spj_tahap', 'jenis_belanja_tahap_id')) {
            return;
        }

        Schema::table('dokumen_spj_tahap', function (Blueprint $table): void {
            $table->dropUnique('dokumen_spj_tahap_jenis_tahap_unique');
            $table->dropConstrainedForeignId('jenis_belanja_tahap_id');
        });
    }
};
