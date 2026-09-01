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
        Schema::create('template_kelengkapans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_belanja_id')->constrained('jenis_belanjas')->onDelete('cascade');
            $table->string('nama_dokumen', 200);
            $table->text('deskripsi')->nullable();
            $table->boolean('is_wajib')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_kelengkapans');
    }
};
