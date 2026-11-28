<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('user') && ! Schema::hasColumn('user', 'pengelola_akun')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->boolean('pengelola_akun')->default(false);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('user') && Schema::hasColumn('user', 'pengelola_akun')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->dropColumn('pengelola_akun');
            });
        }
    }
};
