<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_harian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semester')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('guru_masuk_id')
                ->constrained('guru')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->date('tanggal_absensi');
            $table->time('waktu_masuk');
            $table->string('foto_kelas', 255);
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(
                ['kelas_id', 'tanggal_absensi'],
                'absensi_harian_kelas_tanggal_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_harian');
    }
};