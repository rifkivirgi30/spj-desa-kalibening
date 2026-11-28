<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $duplicateChecklistIds = DB::table('dokumens')
            ->select('checklist_kegiatan_id')
            ->whereNotNull('checklist_kegiatan_id')
            ->groupBy('checklist_kegiatan_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('checklist_kegiatan_id');

        if ($duplicateChecklistIds->isNotEmpty()) {
            throw new RuntimeException(
                'Cannot enforce one PDF per checklist. Duplicate document records exist for checklist IDs: '
                . $duplicateChecklistIds->implode(', ')
                . '. Resolve these records before rerunning this migration.'
            );
        }

        Schema::table('dokumens', function (Blueprint $table) {
            $table->unique('checklist_kegiatan_id', 'dokumens_one_per_checklist_unique');
        });
    }

    public function down(): void
    {
        Schema::table('dokumens', function (Blueprint $table) {
            $table->dropUnique('dokumens_one_per_checklist_unique');
        });
    }
};
