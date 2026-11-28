<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user', function (Blueprint $table): void {
            $table->string('name', 255)->change();
        });
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();
        $lengthExpression = $driver === 'sqlite' ? 'length(name)' : 'CHAR_LENGTH(name)';

        if (DB::table('user')->whereRaw($lengthExpression.' > 30')->exists()) {
            throw new RuntimeException('Kolom name tidak dapat dipersempit karena ada nama yang lebih panjang dari 30 karakter.');
        }

        Schema::table('user', function (Blueprint $table): void {
            $table->string('name', 30)->change();
        });
    }
};
