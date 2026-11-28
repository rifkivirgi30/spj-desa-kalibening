<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('dokumen_spj_tahapan', 'jenis_belanja_id')) {
            return;
        }

        if (DB::table('dokumen_spj_tahapan')->whereNotNull('jenis_belanja_id')->exists()) {
            throw new RuntimeException(
                'Migration dibatalkan: masih ada dokumen SPJ yang terhubung langsung ke jenis belanja. '
                .'Pindahkan atau tinjau data tersebut sebelum menghapus kolom jenis_belanja_id.'
            );
        }

        $driver = DB::connection()->getDriverName();
        Schema::table('dokumen_spj_tahapan', function (Blueprint $table) use ($driver): void {
            if ($driver === 'sqlite') {
                // SQLite rebuilds the table and identifies the FK by its column.
                $table->dropForeign(['jenis_belanja_id']);
            } else {
                // MySQL retains the original plural FK name after table rename.
                $table->dropForeign('dokumen_spj_tahapans_jenis_belanja_id_foreign');
            }
            $table->dropColumn('jenis_belanja_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('dokumen_spj_tahapan', 'jenis_belanja_id')) {
            return;
        }

        Schema::table('dokumen_spj_tahapan', function (Blueprint $table): void {
            $table->foreignId('jenis_belanja_id')
                ->nullable()
                ->after('slot_key')
                ->constrained('jenis_belanja')
                ->restrictOnDelete();
        });
    }
};
