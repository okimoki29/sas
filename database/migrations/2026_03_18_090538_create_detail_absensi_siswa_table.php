<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_absensi_siswa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('absensi_harian_id')
                ->constrained('absensi_harian')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->enum('status_kehadiran', ['hadir', 'sakit', 'izin', 'alpha']);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['absensi_harian_id', 'siswa_id'], 'detail_absensi_siswa_absensi_siswa_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_absensi_siswa');
    }
};