<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user') && ! Schema::hasColumn('user', 'wajib_ganti_kata_sandi')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->boolean('wajib_ganti_kata_sandi')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('user') && Schema::hasColumn('user', 'wajib_ganti_kata_sandi')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->dropColumn('wajib_ganti_kata_sandi');
            });
        }
    }
};
