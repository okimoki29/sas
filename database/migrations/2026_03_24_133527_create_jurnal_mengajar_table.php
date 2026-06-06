<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnal_mengajar', function (Blueprint $table) {
            $table->id();

            $table->foreignId('jadwal_pelajaran_id')
                ->constrained('jadwal_pelajaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('guru_id')
                ->constrained('guru')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('mata_pelajaran_id')
                ->constrained('mata_pelajaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('semester_id')
                ->constrained('semester')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->date('tanggal_jurnal');
            $table->text('materi');
            $table->text('kegiatan_pembelajaran');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(
                ['jadwal_pelajaran_id', 'tanggal_jurnal'],
                'jurnal_mengajar_jadwal_tanggal_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnal_mengajar');
    }
};