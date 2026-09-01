<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('checklist_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_jenis_belanja_id')->constrained('kegiatan_jenis_belanja')->onDelete('cascade');
            $table->string('nama_dokumen', 200);
            $table->boolean('is_wajib')->default(true);
            $table->boolean('is_lengkap')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('checklist_kegiatans');
    }
};
