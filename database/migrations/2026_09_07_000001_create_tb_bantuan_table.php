<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_bantuan', function (Blueprint $table) {
            $table->id('id_bantuan');
            $table->string('nama_program');
            $table->string('sumber_dana');
            $table->year('periode_tahun');
            $table->integer('kuota');
            $table->integer('terisi')->default(0);
            $table->enum('status', ['Aktif', 'Selesai'])->default('Aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_bantuan');
    }
};