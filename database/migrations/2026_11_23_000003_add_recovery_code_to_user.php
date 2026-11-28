<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user') && ! Schema::hasColumn('user', 'kode_pemulihan')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->string('kode_pemulihan')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('user') && Schema::hasColumn('user', 'kode_pemulihan')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->dropColumn('kode_pemulihan');
            });
        }
    }
};
