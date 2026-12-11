<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengaturan', function (Blueprint $table) {
            $table->id('id_pengaturan');
            $table->string('nama_aplikasi', 100)->default('SIDKES');
            $table->string('nama_desa', 150)->default('Kemurang Wetan');
            $table->string('kecamatan', 150)->nullable();
            $table->string('kabupaten', 150)->nullable();
            $table->string('nama_kepala_desa', 150)->nullable();
            $table->string('subjudul', 255)->nullable();
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('icon_class', 100)->default('bi-building');
            $table->string('warna_utama', 7)->default('#004D40');
            $table->timestamps();
        });

        DB::table('tb_pengaturan')->insert([
            'id_pengaturan' => 1,
            'nama_aplikasi' => 'SIDKES',
            'nama_desa' => 'Kemurang Wetan',
            'kecamatan' => 'Tanjung',
            'kabupaten' => 'Brebes',
            'nama_kepala_desa' => '',
            'subjudul' => 'Sistem Informasi Data Terpadu Kesejahteraan Sosial',
            'icon_class' => 'bi-building',
            'warna_utama' => '#004D40',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengaturan');
    }
};
