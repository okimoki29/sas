<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('absensi_harian', function (Blueprint $table) {
            $table->foreignId('guru_keluar_id')
                ->nullable()
                ->after('guru_masuk_id')
                ->constrained('guru')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->time('waktu_keluar')
                ->nullable()
                ->after('waktu_masuk');

            $table->text('catatan_keluar')
                ->nullable()
                ->after('catatan');
        });
    }

    public function down(): void
    {
        Schema::table('absensi_harian', function (Blueprint $table) {
            $table->dropConstrainedForeignId('guru_keluar_id');
            $table->dropColumn('waktu_keluar');
            $table->dropColumn('catatan_keluar');
        });
    }
};