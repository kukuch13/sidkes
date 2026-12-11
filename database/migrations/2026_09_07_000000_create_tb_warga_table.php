<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_warga', function (Blueprint $table) {
            $table->id('id_warga');
            $table->string('no_kk', 16);
            $table->string('nik', 16)->unique();
            $table->string('nama_lengkap');
            $table->string('alamat_rt');
            $table->enum('status_ekonomi', ['Sangat Miskin', 'Miskin', 'Rentan Miskin']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_warga');
    }
};
