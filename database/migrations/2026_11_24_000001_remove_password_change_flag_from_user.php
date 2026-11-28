<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('user') || ! Schema::hasColumn('user', 'wajib_ganti_kata_sandi')) {
            return;
        }

        // Preserve the forced security setup for flagged users by clearing
        // their recovery code; NULL is now the single setup-required marker.
        if (Schema::hasColumn('user', 'kode_pemulihan')) {
            DB::table('user')
                ->where('wajib_ganti_kata_sandi', true)
                ->update(['kode_pemulihan' => null]);
        }

        Schema::table('user', function (Blueprint $table): void {
            $table->dropColumn('wajib_ganti_kata_sandi');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('user') && ! Schema::hasColumn('user', 'wajib_ganti_kata_sandi')) {
            Schema::table('user', function (Blueprint $table): void {
                $table->boolean('wajib_ganti_kata_sandi')->default(false);
            });
        }
    }
};
