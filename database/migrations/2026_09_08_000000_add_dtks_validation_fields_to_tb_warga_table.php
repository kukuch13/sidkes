<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_warga', function (Blueprint $table) {
            $table->string('jenis_kelamin', 1)
                ->nullable();
            $table->date('tanggal_lahir')
                ->nullable();
            $table->string('status_perkawinan', 30)
                ->nullable();
            $table->unsignedTinyInteger('jumlah_tanggungan')
                ->default(0);
            $table->string('pekerjaan', 100)
                ->nullable();
            $table->unsignedBigInteger('penghasilan_bulanan')
                ->nullable();
            $table->string('kepemilikan_rumah', 30)
                ->nullable();
            $table->string('kondisi_rumah', 30)
                ->nullable();
            $table->string('nomor_telepon', 20)
                ->nullable();
            $table->text('catatan_dtks')
                ->nullable();

            $table->string('status_validasi', 20)
                ->default('Disetujui');
            $table->string('sumber_data', 30)
                ->default('Admin Desa');
            $table->foreignId('id_pengusul')
                ->nullable()
                ->constrained('tb_users', 'id_user')
                ->nullOnDelete();
            $table->dateTime('tanggal_pengajuan')
                ->nullable();
            $table->foreignId('id_validator')
                ->nullable()
                ->constrained('tb_users', 'id_user')
                ->nullOnDelete();
            $table->dateTime('tanggal_validasi')
                ->nullable();
            $table->text('alasan_penolakan')
                ->nullable();

            $table->index(['status_validasi', 'alamat_rt']);
        });
    }

    public function down(): void
    {
        Schema::table('tb_warga', function (Blueprint $table) {
            $table->dropForeign(['id_pengusul']);
            $table->dropForeign(['id_validator']);
            $table->dropIndex(['status_validasi', 'alamat_rt']);
            $table->dropColumn([
                'jenis_kelamin',
                'tanggal_lahir',
                'status_perkawinan',
                'jumlah_tanggungan',
                'pekerjaan',
                'penghasilan_bulanan',
                'kepemilikan_rumah',
                'kondisi_rumah',
                'nomor_telepon',
                'catatan_dtks',
                'status_validasi',
                'sumber_data',
                'id_pengusul',
                'tanggal_pengajuan',
                'id_validator',
                'tanggal_validasi',
                'alasan_penolakan',
            ]);
        });
    }
};
