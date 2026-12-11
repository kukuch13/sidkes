<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_pengaturan', function (Blueprint $table) {
            $table->string('instagram_url', 255)->nullable();
            $table->string('facebook_url', 255)->nullable();
            $table->text('maps_url')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('tb_pengaturan', function (Blueprint $table) {
            $table->dropColumn([
                'instagram_url',
                'facebook_url',
                'maps_url',
            ]);
        });
    }
};
