<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $renames = [
        'users' => 'user',
        'bidangs' => 'bidang',
        'kegiatans' => 'kegiatan',
        'jenis_belanjas' => 'jenis_belanja',
        'tahap_kegiatans' => 'tahap_kegiatan',
        'tahap_jenis_belanjas' => 'tahap_jenis_belanja',
        'dokumen_spj_tahapans' => 'dokumen_spj_tahapan',
        'foto_tahap_kegiatans' => 'foto_tahap_kegiatan',
    ];

    public function up(): void
    {
        foreach ($this->renames as $oldName => $newName) {
            if (Schema::hasTable($oldName) && !Schema::hasTable($newName)) {
                Schema::rename($oldName, $newName);
            }
        }
    }

    public function down(): void
    {
        foreach (array_reverse($this->renames, true) as $oldName => $newName) {
            if (Schema::hasTable($newName) && !Schema::hasTable($oldName)) {
                Schema::rename($newName, $oldName);
            }
        }

    }
};
