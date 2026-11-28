<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklist_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_jenis_belanja_id')
                ->constrained('kegiatan_jenis_belanja')
                ->cascadeOnDelete();
            $table->string('nama_dokumen', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_kegiatans');
    }
};
