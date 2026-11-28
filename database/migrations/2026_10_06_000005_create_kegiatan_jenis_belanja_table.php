<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kegiatan_jenis_belanja', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')
                ->constrained('kegiatans')
                ->cascadeOnDelete();
            $table->foreignId('jenis_belanja_id')
                ->constrained('jenis_belanjas')
                ->restrictOnDelete();
            $table->unique(['kegiatan_id', 'jenis_belanja_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatan_jenis_belanja');
    }
};
