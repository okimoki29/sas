<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_absensi_pulang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('absensi_harian_id')
                ->constrained('absensi_harian')
                ->cascadeOnDelete();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->cascadeOnDelete();

            $table->enum('status_pulang', [
                'pulang',
                'pulang_awal',
                'tidak_tercatat',
            ])->default('tidak_tercatat');

            $table->time('jam_pulang_awal')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->unique(
                ['absensi_harian_id', 'siswa_id'],
                'detail_absensi_pulang_absensi_siswa_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_absensi_pulang');
    }
};