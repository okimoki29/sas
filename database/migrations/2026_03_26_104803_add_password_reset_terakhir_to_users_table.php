<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'password_reset_terakhir')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('password_reset_terakhir', 100)
                    ->nullable()
                    ->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'password_reset_terakhir')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('password_reset_terakhir');
            });
        }
    }
};