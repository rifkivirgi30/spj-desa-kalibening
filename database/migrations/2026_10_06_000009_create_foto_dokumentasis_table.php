<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_dokumentasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dokumentasi_kegiatan_id')
                ->constrained('dokumentasi_kegiatans')
                ->cascadeOnDelete();
            $table->string('nama_file_original', 255);
            $table->string('storage_path', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_dokumentasis');
    }
};
