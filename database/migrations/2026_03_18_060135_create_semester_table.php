<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semester', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tahun_ajaran_id')
                ->constrained(table: 'tahun_ajaran')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('nama_semester', 20);
            $table->unsignedTinyInteger('urutan_semester');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->boolean('is_aktif')->default(false);

            $table->timestamps();

            $table->unique(
                ['tahun_ajaran_id', 'urutan_semester'],
                'semester_tahun_ajaran_urutan_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semester');
    }
};