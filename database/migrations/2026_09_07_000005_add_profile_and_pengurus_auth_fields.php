<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_users', function (Blueprint $table) {
            $table->string('nama_lengkap', 150)
                ->nullable()
                ->after('username');
            $table->string('foto_path')
                ->nullable()
                ->after('nama_lengkap');
        });

        Schema::table('tb_pengurus_wilayah', function (Blueprint $table) {
            $table->unsignedBigInteger('id_user')
                ->nullable()
                ->after('id_pengurus');
            $table->unique('id_user');
            $table->foreign('id_user')
                ->references('id_user')
                ->on('tb_users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tb_pengurus_wilayah', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
            $table->dropUnique(['id_user']);
            $table->dropColumn('id_user');
        });

        Schema::table('tb_users', function (Blueprint $table) {
            $table->dropColumn(['nama_lengkap', 'foto_path']);
        });
    }
};
