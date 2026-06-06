<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_pelajaran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelas_id')
                ->constrained('kelas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('hari_id')
                ->constrained('hari')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('jam_pelajaran_id')
                ->constrained('jam_pelajaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->enum('jenis_jadwal', ['pelajaran', 'non_pelajaran']);

            $table->foreignId('guru_id')
                ->nullable()
                ->constrained('guru')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('mata_pelajaran_id')
                ->nullable()
                ->constrained('mata_pelajaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->boolean('is_aktif')->default(true);
            $table->timestamps();

            $table->unique(
                ['kelas_id', 'hari_id', 'jam_pelajaran_id'],
                'jadwal_pelajaran_kelas_hari_jam_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_pelajaran');
    }
};