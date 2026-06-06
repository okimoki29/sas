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

            if (!Schema::hasColumn('detail_jurnal_siswa', 'siswa_id')) {
                $table->unsignedBigInteger('siswa_id')->nullable()->after('jurnal_mengajar_id');
            }

            if (!Schema::hasColumn('detail_jurnal_siswa', 'status_keikutsertaan')) {
                $table->enum('status_keikutsertaan', [
                    'bolos',
                    'izin_keluar',
                    'terlambat',
                    'tidak_masuk_kelas',
                ])->nullable()->after('siswa_id');
            }

            if (!Schema::hasColumn('detail_jurnal_siswa', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status_keikutsertaan');
            }
        });

        // isi nullability agar data baru bisa dipakai normal
        DB::statement("
            ALTER TABLE detail_jurnal_siswa
            MODIFY jurnal_mengajar_id BIGINT UNSIGNED NOT NULL,
            MODIFY siswa_id BIGINT UNSIGNED NOT NULL,
            MODIFY status_keikutsertaan ENUM('bolos','izin_keluar','terlambat','tidak_masuk_kelas') NOT NULL
        ");

        // foreign key ke jurnal_mengajar
        $fkJurnal = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'detail_jurnal_siswa'
              AND COLUMN_NAME = 'jurnal_mengajar_id'
              AND REFERENCED_TABLE_NAME = 'jurnal_mengajar'
        ");

        if (count($fkJurnal) === 0) {
            Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
                $table->foreign('jurnal_mengajar_id', 'detail_jurnal_siswa_jurnal_mengajar_id_foreign')
                    ->references('id')
                    ->on('jurnal_mengajar')
                    ->cascadeOnDelete();
            });
        }

        // foreign key ke siswa
        $fkSiswa = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'detail_jurnal_siswa'
              AND COLUMN_NAME = 'siswa_id'
              AND REFERENCED_TABLE_NAME = 'siswa'
        ");

        if (count($fkSiswa) === 0) {
            Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
                $table->foreign('siswa_id', 'detail_jurnal_siswa_siswa_id_foreign')
                    ->references('id')
                    ->on('siswa')
                    ->cascadeOnDelete();
            });
        }

        // unique supaya 1 siswa tidak dobel dalam 1 jurnal
        $indexExists = DB::select("
            SELECT INDEX_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'detail_jurnal_siswa'
              AND INDEX_NAME = 'detail_jurnal_siswa_jurnal_siswa_unique'
        ");

        if (count($indexExists) === 0) {
            Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
                $table->unique(
                    ['jurnal_mengajar_id', 'siswa_id'],
                    'detail_jurnal_siswa_jurnal_siswa_unique'
                );
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // drop unique index kalau ada
        $indexExists = DB::select("
            SELECT INDEX_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'detail_jurnal_siswa'
              AND INDEX_NAME = 'detail_jurnal_siswa_jurnal_siswa_unique'
        ");

        if (count($indexExists) > 0) {
            Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
                $table->dropUnique('detail_jurnal_siswa_jurnal_siswa_unique');
            });
        }

        // drop foreign key jurnal_mengajar_id kalau ada
        $fkJurnal = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'detail_jurnal_siswa'
              AND COLUMN_NAME = 'jurnal_mengajar_id'
              AND REFERENCED_TABLE_NAME = 'jurnal_mengajar'
        ");

        foreach ($fkJurnal as $fk) {
            Schema::table('detail_jurnal_siswa', function (Blueprint $table) use ($fk) {
                $table->dropForeign($fk->CONSTRAINT_NAME);
            });
        }

        // drop foreign key siswa_id kalau ada
        $fkSiswa = DB::select("
            SELECT CONSTRAINT_NAME
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'detail_jurnal_siswa'
              AND COLUMN_NAME = 'siswa_id'
              AND REFERENCED_TABLE_NAME = 'siswa'
        ");

        foreach ($fkSiswa as $fk) {
            Schema::table('detail_jurnal_siswa', function (Blueprint $table) use ($fk) {
                $table->dropForeign($fk->CONSTRAINT_NAME);
            });
        }

        Schema::table('detail_jurnal_siswa', function (Blueprint $table) {
            if (Schema::hasColumn('detail_jurnal_siswa', 'keterangan')) {
                $table->dropColumn('keterangan');
            }

            if (Schema::hasColumn('detail_jurnal_siswa', 'status_keikutsertaan')) {
                $table->dropColumn('status_keikutsertaan');
            }

            if (Schema::hasColumn('detail_jurnal_siswa', 'siswa_id')) {
                $table->dropColumn('siswa_id');
            }

            if (Schema::hasColumn('detail_jurnal_siswa', 'jurnal_mengajar_id')) {
                $table->dropColumn('jurnal_mengajar_id');
            }
        });
    }
};