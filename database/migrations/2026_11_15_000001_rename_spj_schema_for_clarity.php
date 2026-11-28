<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tableRenames = [
        'user' => 'pengguna',
        'tahap_jenis_belanja' => 'jenis_belanja_tahap',
        'dokumen_spj_tahapan' => 'dokumen_spj_tahap',
        'foto_tahap_kegiatan' => 'foto_dokumentasi_tahap',
    ];

    public function up(): void
    {
        foreach ($this->tableRenames as $oldName => $newName) {
            if (Schema::hasTable($oldName) && !Schema::hasTable($newName)) {
                Schema::rename($oldName, $newName);
            }
        }

        $this->renameColumnIfPresent('kegiatan', 'spj_selesai', 'status_arsip');
        $this->renameColumnIfPresent('jenis_belanja', 'nama', 'nama_jenis_belanja');

        foreach (['dokumen_spj_tahap', 'foto_dokumentasi_tahap'] as $table) {
            $this->renameColumnIfPresent($table, 'storage_path', 'lokasi_penyimpanan');
            $this->renameColumnIfPresent($table, 'file_size', 'ukuran_file_byte');
        }

        $this->renameColumnIfPresent('dokumen_spj_tahap', 'slot_key', 'kategori_dokumen');
    }

    public function down(): void
    {
        $this->renameColumnIfPresent('dokumen_spj_tahap', 'kategori_dokumen', 'slot_key');

        foreach (['foto_dokumentasi_tahap', 'dokumen_spj_tahap'] as $table) {
            $this->renameColumnIfPresent($table, 'ukuran_file_byte', 'file_size');
            $this->renameColumnIfPresent($table, 'lokasi_penyimpanan', 'storage_path');
        }

        $this->renameColumnIfPresent('jenis_belanja', 'nama_jenis_belanja', 'nama');
        $this->renameColumnIfPresent('kegiatan', 'status_arsip', 'spj_selesai');

        foreach (array_reverse($this->tableRenames, true) as $oldName => $newName) {
            if (Schema::hasTable($newName) && !Schema::hasTable($oldName)) {
                Schema::rename($newName, $oldName);
            }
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
