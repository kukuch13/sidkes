<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengurus_wilayah', function (Blueprint $table) {
            $table->id('id_pengurus');
            $table->string('jenis', 2);
            $table->string('nomor_wilayah', 20);
            $table->string('nama_ketua', 150);
            $table->string('nik', 16)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->string('alamat')->nullable();
            $table->string('status', 15)->default('Aktif');
            $table->timestamps();

            $table->unique(['jenis', 'nomor_wilayah']);
            $table->index(['jenis', 'status']);
            $table->index('nama_ketua');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengurus_wilayah');
    }
};
