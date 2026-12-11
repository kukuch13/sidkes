<?php

namespace App\Providers;

use App\Models\Pengaturan;
use App\Models\UsulanBantuan;
use App\Models\Warga;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(
            ['layouts.admin', 'layouts.app', 'layouts.dashboard'],
            function ($view): void {
                $hasSettingsTable = Schema::hasTable(
                    'tb_pengaturan'
                );
                $hasUsulanTable = Schema::hasTable(
                    'tb_usulan_bantuan'
                );
                $hasWargaTable = Schema::hasTable('tb_warga');
                $hasWargaValidationColumns = $hasWargaTable
                    && Schema::hasColumn('tb_warga', 'status_validasi');

                $settings = $hasSettingsTable
                    ? Pengaturan::current()
                    : new Pengaturan(
                        Pengaturan::defaults()
                    );

                $pendingCount = $hasUsulanTable
                    ? UsulanBantuan::where(
                        'status',
                        'Pending'
                    )->count()
                    : 0;

                $pendingWargaCount = $hasWargaValidationColumns
                    ? Warga::where('status_validasi', 'Pending')->count()
                    : 0;

                $view->with([
                    'siteSettings' => $settings,
                    'pendingCount' => $pendingCount,
                    'pendingWargaCount' => $pendingWargaCount,
                ]);
            }
        );
    }
}
