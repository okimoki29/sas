<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
            if (!Schema::hasColumn('detail_jurnal_siswa', 'jurnal_mengajar_id')) {
                $table->unsignedBigInteger('jurnal_mengajar_id')->nullable()->after('id');
            }
        });

        Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
            $foreignKeys = collect(DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'detail_jurnal_siswa'
                  AND COLUMN_NAME = 'jurnal_mengajar_id'
                  AND REFERENCED_TABLE_NAME = 'jurnal_mengajar'
            "))->pluck('CONSTRAINT_NAME')->all();

            if (empty($foreignKeys)) {
                $table->foreign('jurnal_mengajar_id', 'detail_jurnal_siswa_jurnal_mengajar_id_foreign')
                    ->references('id')
                    ->on('jurnal_mengajar')
                    ->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
            $foreignKeys = collect(DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'detail_jurnal_siswa'
                  AND COLUMN_NAME = 'jurnal_mengajar_id'
                  AND REFERENCED_TABLE_NAME = 'jurnal_mengajar'
            "))->pluck('CONSTRAINT_NAME')->all();

            foreach ($foreignKeys as $foreignKey) {
                $table->dropForeign($foreignKey);
            }

            if (Schema::hasColumn('detail_jurnal_siswa', 'jurnal_mengajar_id')) {
                $table->dropColumn('jurnal_mengajar_id');
            }
        });
    }
};