<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_usulan_bantuan', function (Blueprint $table) {
            $table->id('id_usulan');

            $table->foreignId('id_warga')
                ->constrained('tb_warga', 'id_warga')
                ->restrictOnDelete();

            $table->foreignId('id_bantuan')
                ->nullable()
                ->constrained('tb_bantuan', 'id_bantuan')
                ->restrictOnDelete();

            $table->date('tanggal_usulan');
            $table->string('pengusul_rt', 100);
            $table->text('keterangan')->nullable();

            $table->enum('status', [
                'Pending',
                'Disetujui',
                'Ditolak',
            ])->default('Pending');

            $table->text('alasan_penolakan')->nullable();
            $table->dateTime('tanggal_validasi')->nullable();
            $table->dateTime('tanggal_penyaluran')->nullable();

            $table->foreignId('id_validator')
                ->nullable()
                ->constrained('tb_users', 'id_user')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['status', 'tanggal_usulan']);
            $table->index('tanggal_penyaluran');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_usulan_bantuan');
    }
};
