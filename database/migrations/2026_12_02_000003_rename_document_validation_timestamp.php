<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['dokumen_umum', 'dokumen_jenis_belanja'] as $tableName) {
            if (Schema::hasColumn($tableName, 'diverifikasi_pada')
                && ! Schema::hasColumn($tableName, 'divalidasi_pada')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->renameColumn('diverifikasi_pada', 'divalidasi_pada');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['dokumen_umum', 'dokumen_jenis_belanja'] as $tableName) {
            if (Schema::hasColumn($tableName, 'divalidasi_pada')
                && ! Schema::hasColumn($tableName, 'diverifikasi_pada')) {
                Schema::table($tableName, function (Blueprint $table): void {
                    $table->renameColumn('divalidasi_pada', 'diverifikasi_pada');
                });
            }
        }
    }
};
