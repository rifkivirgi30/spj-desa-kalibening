<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('tahap_kegiatan', 'status_persetujuan_kades')) {
            return;
        }

        Schema::table('tahap_kegiatan', function (Blueprint $table): void {
            $table->string('status_persetujuan_kades', 30)->default('belum_diajukan');
            $table->text('catatan_kades')->nullable();
        });
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['status_persetujuan_kades', 'catatan_kades'],
            fn (string $column): bool => Schema::hasColumn('tahap_kegiatan', $column),
        ));

        if ($columns !== []) {
            Schema::table('tahap_kegiatan', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }
};
