<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foto_dokumentasis', function (Blueprint $table) {
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('foto_dokumentasis', function (Blueprint $table) {
            $table->dropColumn(['progress_percentage', 'keterangan']);
        });
    }
};
