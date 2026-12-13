<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PRIMARY_KEYS = [
        'user' => 'user_id',
        'bidang' => 'bidang_id',
        'kegiatan' => 'kegiatan_id',
        'tahapan_kegiatan' => 'tahapan_kegiatan_id',
        'jenis_belanja' => 'jenis_belanja_id',
        'dokumen_umum' => 'dokumen_umum_id',
        'dokumen_jenis_belanja' => 'dokumen_jenis_belanja_id',
        'foto_kegiatan' => 'foto_kegiatan_id',
    ];

    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            foreach (self::PRIMARY_KEYS as $tableName => $primaryKey) {
                if (Schema::hasColumn($tableName, 'id')) {
                    Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn('id', $primaryKey));
                }
            }

            return;
        }

        $foreignKeys = $this->foreignKeys();
        $this->dropForeignKeys($foreignKeys);

        foreach (self::PRIMARY_KEYS as $tableName => $primaryKey) {
            if (! Schema::hasColumn($tableName, 'id')) {
                continue;
            }

            Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn('id', $primaryKey));
        }

        $this->restoreForeignKeys($foreignKeys, self::PRIMARY_KEYS, 'up');
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'sqlite') {
            foreach (self::PRIMARY_KEYS as $tableName => $primaryKey) {
                if (Schema::hasColumn($tableName, $primaryKey)) {
                    Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn($primaryKey, 'id'));
                }
            }

            return;
        }

        $foreignKeys = $this->foreignKeys();
        $this->dropForeignKeys($foreignKeys);

        foreach (self::PRIMARY_KEYS as $tableName => $primaryKey) {
            if (! Schema::hasColumn($tableName, $primaryKey)) {
                continue;
            }

            Schema::table($tableName, fn (Blueprint $table) => $table->renameColumn($primaryKey, 'id'));
        }

        $this->restoreForeignKeys($foreignKeys, self::PRIMARY_KEYS, 'down');
    }

    private function foreignKeys(): array
    {
        return collect(array_keys(self::PRIMARY_KEYS))
            ->flatMap(fn (string $table) => collect(Schema::getForeignKeys($table))->map(fn (array $foreignKey) => $foreignKey + ['table' => $table]))
            ->all();
    }

    private function dropForeignKeys(array $foreignKeys): void
    {
        foreach ($foreignKeys as $foreignKey) {
            Schema::table($foreignKey['table'], function (Blueprint $table) use ($foreignKey): void {
                $table->dropForeign($foreignKey['name']);
            });
        }
    }

    private function restoreForeignKeys(array $foreignKeys, array $primaryKeys, string $direction): void
    {
        foreach ($foreignKeys as $foreignKey) {
            $referencedColumns = $foreignKey['foreign_columns'];
            $targetKey = $primaryKeys[$foreignKey['foreign_table']] ?? null;

            if ($targetKey !== null) {
                $from = $direction === 'up' ? 'id' : $targetKey;
                $to = $direction === 'up' ? $targetKey : 'id';
                $referencedColumns = array_map(
                    fn (string $column) => $column === $from ? $to : $column,
                    $referencedColumns
                );
            }

            Schema::table($foreignKey['table'], function (Blueprint $table) use ($foreignKey, $referencedColumns): void {
                $constraint = $table->foreign($foreignKey['columns'], $foreignKey['name'])
                    ->references($referencedColumns)
                    ->on($foreignKey['foreign_table']);

                if ($foreignKey['on_update'] !== 'no action') {
                    $constraint->onUpdate($foreignKey['on_update']);
                }

                if ($foreignKey['on_delete'] !== 'no action') {
                    $constraint->onDelete($foreignKey['on_delete']);
                }
            });
        }
    }
};
