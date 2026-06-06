<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('detail_absensi_pulang', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_absensi_pulang', 'absensi_harian_id')) {
                $table->foreignId('absensi_harian_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('absensi_harian')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('detail_absensi_pulang', 'siswa_id')) {
                $table->foreignId('siswa_id')
                    ->nullable()
                    ->after('absensi_harian_id')
                    ->constrained('siswa')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('detail_absensi_pulang', 'status_pulang')) {
                $table->enum('status_pulang', ['pulang', 'pulang_awal', 'tidak_tercatat'])
                    ->default('tidak_tercatat')
                    ->after('siswa_id');
            }

            if (!Schema::hasColumn('detail_absensi_pulang', 'jam_pulang_awal')) {
                $table->time('jam_pulang_awal')
                    ->nullable()
                    ->after('status_pulang');
            }

            if (!Schema::hasColumn('detail_absensi_pulang', 'catatan')) {
                $table->text('catatan')
                    ->nullable()
                    ->after('jam_pulang_awal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('detail_absensi_pulang', function (Blueprint $table) {
            if (Schema::hasColumn('detail_absensi_pulang', 'catatan')) {
                $table->dropColumn('catatan');
            }

            if (Schema::hasColumn('detail_absensi_pulang', 'jam_pulang_awal')) {
                $table->dropColumn('jam_pulang_awal');
            }

            if (Schema::hasColumn('detail_absensi_pulang', 'status_pulang')) {
                $table->dropColumn('status_pulang');
            }

            if (Schema::hasColumn('detail_absensi_pulang', 'siswa_id')) {
                $table->dropConstrainedForeignId('siswa_id');
            }

            if (Schema::hasColumn('detail_absensi_pulang', 'absensi_harian_id')) {
                $table->dropConstrainedForeignId('absensi_harian_id');
            }
        });
    }
};