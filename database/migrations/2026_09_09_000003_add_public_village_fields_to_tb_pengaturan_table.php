<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_pengaturan', function (Blueprint $table) {
            $table->text('deskripsi_desa')->nullable();
            $table->string('alamat_desa', 255)->nullable();
            $table->string('telepon_desa', 30)->nullable();
            $table->string('email_desa', 150)->nullable();
            $table->string('jam_pelayanan', 255)->nullable();
        });

        DB::table('tb_pengaturan')
            ->where('id_pengaturan', 1)
            ->update([
                'deskripsi_desa' => 'Portal informasi dan pelayanan data kesejahteraan sosial Desa Kemurang Wetan.',
                'jam_pelayanan' => 'Senin–Jumat, 08.00–15.00 WIB',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('tb_pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'deskripsi_desa',
                'alamat_desa',
                'telepon_desa',
                'email_desa',
                'jam_pelayanan',
            ]);
        });
    }
};
