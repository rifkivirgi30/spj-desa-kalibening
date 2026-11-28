<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pengguna') && !Schema::hasTable('user')) {
            Schema::rename('pengguna', 'user');
        }

        foreach (['dokumen_spj_tahap', 'foto_dokumentasi_tahap'] as $table) {
            $this->renameColumnIfPresent($table, 'nama_file_original', 'nama_file');
            $this->renameColumnIfPresent($table, 'ukuran_file_byte', 'ukuran_file');
        }
    }

    public function down(): void
    {
        foreach (['foto_dokumentasi_tahap', 'dokumen_spj_tahap'] as $table) {
            $this->renameColumnIfPresent($table, 'ukuran_file', 'ukuran_file_byte');
            $this->renameColumnIfPresent($table, 'nama_file', 'nama_file_original');
        }

        if (Schema::hasTable('user') && !Schema::hasTable('pengguna')) {
            Schema::rename('user', 'pengguna');
        }
    }

    private function renameColumnIfPresent(string $table, string $oldName, string $newName): void
    {
        if (!Schema::hasTable($table) || !Schema::hasColumn($table, $oldName) || Schema::hasColumn($table, $newName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($oldName, $newName): void {
            $blueprint->renameColumn($oldName, $newName);
        });
    }
};
