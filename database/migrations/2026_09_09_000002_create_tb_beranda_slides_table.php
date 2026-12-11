<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_beranda_slides', function (Blueprint $table) {
            $table->id('id_slide');
            $table->string('judul', 150)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('gambar_path');
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['aktif', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_beranda_slides');
    }
};
