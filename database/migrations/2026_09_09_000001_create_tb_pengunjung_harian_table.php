<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengunjung_harian', function (Blueprint $table) {
            $table->id('id_pengunjung');
            $table->date('tanggal')->unique();
            $table->unsignedBigInteger('jumlah')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengunjung_harian');
    }
};
