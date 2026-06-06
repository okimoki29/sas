<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_jurnal_siswa', function (Blueprint $table) {
            $table->id();

            // Relasi ke jurnal
            $table->foreignId('jurnal_mengajar_id')
                ->constrained('jurnal_mengajar')
                ->cascadeOnDelete();

            // Relasi ke siswa
            $table->foreignId('siswa_id')
                ->constrained('siswa')
                ->cascadeOnDelete();

            // Status keikutsertaan siswa
            $table->enum('status_keikutsertaan', [
                'bolos',
                'izin_keluar',
                'terlambat',
                'tidak_masuk_kelas'
            ]);

            // Keterangan tambahan (opsional)
            $table->text('keterangan')->nullable();

            $table->timestamps();

            // Supaya 1 siswa tidak dobel di 1 jurnal
            $table->unique(['jurnal_mengajar_id', 'siswa_id'], 'unique_jurnal_siswa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_jurnal_siswa');
    }
};