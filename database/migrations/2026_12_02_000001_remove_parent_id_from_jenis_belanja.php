<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('jenis_belanja', 'parent_id')) {
            return;
        }

        if (DB::getDriverName() === 'sqlite') {
            Schema::disableForeignKeyConstraints();

            try {
                Schema::create('jenis_belanja_without_parent', function (Blueprint $table): void {
                    $table->id();
                    $table->string('kode', 20)->unique();
                    $table->string('nama_jenis_belanja', 255);
                });

                DB::statement('INSERT INTO jenis_belanja_without_parent (id, kode, nama_jenis_belanja) SELECT id, kode, nama_jenis_belanja FROM jenis_belanja');
                Schema::drop('jenis_belanja');
                Schema::rename('jenis_belanja_without_parent', 'jenis_belanja');
            } finally {
                Schema::enableForeignKeyConstraints();
            }

            return;
        }

        $parentForeignKey = collect(Schema::getForeignKeys('jenis_belanja'))
            ->first(fn (array $foreignKey): bool => in_array('parent_id', $foreignKey['columns'] ?? [], true));

        Schema::table('jenis_belanja', function (Blueprint $table) use ($parentForeignKey): void {
            if ($parentForeignKey !== null) {
                $table->dropForeign($parentForeignKey['name']);
            }

            $table->dropColumn('parent_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('jenis_belanja', 'parent_id')) {
            return;
        }

        if (DB::getDriverName() === 'sqlite') {
            Schema::disableForeignKeyConstraints();

            try {
                Schema::create('jenis_belanja_with_parent', function (Blueprint $table): void {
                    $table->id();
                    $table->string('kode', 20)->unique();
                    $table->string('nama_jenis_belanja', 255);
                    $table->foreignId('parent_id')->nullable()->constrained('jenis_belanja_with_parent')->restrictOnDelete();
                });

                DB::statement('INSERT INTO jenis_belanja_with_parent (id, kode, nama_jenis_belanja) SELECT id, kode, nama_jenis_belanja FROM jenis_belanja');
                Schema::drop('jenis_belanja');
                Schema::rename('jenis_belanja_with_parent', 'jenis_belanja');
            } finally {
                Schema::enableForeignKeyConstraints();
            }

            return;
        }

        Schema::table('jenis_belanja', function (Blueprint $table): void {
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('jenis_belanja')
                ->restrictOnDelete();
        });

        $idsByCode = DB::table('jenis_belanja')->pluck('id', 'kode');
        foreach (DB::table('jenis_belanja')->select('id', 'kode')->orderBy('kode')->get() as $jenis) {
            $segments = explode('.', $jenis->kode);
            if (count($segments) <= 2) {
                continue;
            }

            array_pop($segments);
            $parentId = $idsByCode->get(implode('.', $segments));
            if ($parentId !== null) {
                DB::table('jenis_belanja')->where('id', $jenis->id)->update(['parent_id' => $parentId]);
            }
        }
    }
};
