<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'tahap_kegiatans',
        'tahap_jenis_belanjas',
        'dokumen_spj_tahapans',
        'foto_tahap_kegiatans',
    ];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            if (Schema::hasTable($name) && Schema::hasColumn($name, 'created_at') && Schema::hasColumn($name, 'updated_at')) {
                Schema::table($name, fn (Blueprint $table) => $table->dropTimestamps());
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $name) {
            if (Schema::hasTable($name) && !Schema::hasColumn($name, 'created_at') && !Schema::hasColumn($name, 'updated_at')) {
                Schema::table($name, fn (Blueprint $table) => $table->timestamps());
            }
        }
    }
};
