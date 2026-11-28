<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->renameSafely('dokumen_spj_umum', 'dokumen_umum');
        $this->renameSafely('spj_jenis_belanja', 'dokumen_jenis_belanja');
    }

    public function down(): void
    {
        $this->renameSafely('dokumen_umum', 'dokumen_spj_umum');
        $this->renameSafely('dokumen_jenis_belanja', 'spj_jenis_belanja');
    }

    private function renameSafely(string $oldName, string $newName): void
    {
        if (Schema::hasTable($oldName) && Schema::hasTable($newName)) {
            throw new \RuntimeException("Kedua tabel {$oldName} dan {$newName} ditemukan; migrasi dihentikan agar data tidak tertimpa.");
        }

        if (Schema::hasTable($oldName)) {
            Schema::rename($oldName, $newName);
        }
    }
};
