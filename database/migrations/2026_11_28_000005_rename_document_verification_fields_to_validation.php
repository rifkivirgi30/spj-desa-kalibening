<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const TABLES = ['dokumen_umum', 'dokumen_jenis_belanja'];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            $this->renameSafely($tableName, 'status_verifikasi', 'status_validasi');
            $this->renameSafely($tableName, 'catatan_verifikasi', 'catatan_validasi');
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            $this->renameSafely($tableName, 'status_validasi', 'status_verifikasi');
            $this->renameSafely($tableName, 'catatan_validasi', 'catatan_verifikasi');
        }
    }

    private function renameSafely(string $tableName, string $oldName, string $newName): void
    {
        if (! Schema::hasTable($tableName)) {
            return;
        }

        $hasOldColumn = Schema::hasColumn($tableName, $oldName);
        $hasNewColumn = Schema::hasColumn($tableName, $newName);

        if ($hasOldColumn && $hasNewColumn) {
            throw new RuntimeException("Kolom {$oldName} dan {$newName} sama-sama ditemukan pada tabel {$tableName}; migrasi dihentikan agar data tidak tertimpa.");
        }

        if ($hasOldColumn) {
            Schema::table($tableName, function ($table) use ($oldName, $newName): void {
                $table->renameColumn($oldName, $newName);
            });
        }
    }
};
