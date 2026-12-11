<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\PengurusWilayahController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProgramBantuanController;
use App\Http\Controllers\StatistikController;
use App\Http\Controllers\ValidasiUsulanController;
use App\Http\Controllers\WargaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('home');
Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');
Route::get('/statistik/data', [StatistikController::class, 'data'])->name('statistik.data');

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(['auth', 'no.cache'])
    ->name('logout');

Route::middleware(['auth', 'no.cache'])->group(function () {
    Route::get('/dashboard/profil', [ProfilController::class, 'edit'])->name('profile');
    Route::put('/dashboard/profil', [ProfilController::class, 'update'])->name('profile.update');

    Route::middleware(['role:admin'])->prefix('dashboard/admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'adminDashboard'])->name('dashboard');
        Route::get('/dashboard-data', [DashboardController::class, 'dashboardData'])->name('dashboard.data');

        Route::get('/data-warga', [WargaController::class, 'index'])->name('warga');
        Route::post('/data-warga', [WargaController::class, 'store'])->name('warga.store');
        Route::put('/data-warga/{id}', [WargaController::class, 'update'])->name('warga.update');
        Route::delete('/data-warga/{id}', [WargaController::class, 'destroy'])->name('warga.destroy');
        Route::post('/data-warga/import', [WargaController::class, 'import'])->name('warga.import');
        Route::get('/data-warga/validasi', [WargaController::class, 'validationIndex'])->name('warga.validation');
        Route::get('/data-warga/validasi/count', [WargaController::class, 'pendingCount'])->name('warga.validation.count');
        Route::patch('/data-warga/{id}/approve', [WargaController::class, 'approve'])->name('warga.approve');
        Route::patch('/data-warga/{id}/reject', [WargaController::class, 'reject'])->name('warga.reject');

        Route::get('/ketua-rt-rw', [PengurusWilayahController::class, 'index'])->name('pengurus-wilayah');
        Route::post('/ketua-rt-rw', [PengurusWilayahController::class, 'store'])->name('pengurus-wilayah.store');
        Route::put('/ketua-rt-rw/{id}', [PengurusWilayahController::class, 'update'])->name('pengurus-wilayah.update');
        Route::post('/ketua-rt-rw/{id}/reset-password', [PengurusWilayahController::class, 'resetPassword'])->name('pengurus-wilayah.reset-password');
        Route::delete('/ketua-rt-rw/{id}', [PengurusWilayahController::class, 'destroy'])->name('pengurus-wilayah.destroy');

        Route::get('/program-bantuan', [ProgramBantuanController::class, 'index'])->name('program');
        Route::post('/program-bantuan', [ProgramBantuanController::class, 'store'])->name('program.store');
        Route::put('/program-bantuan/{id}', [ProgramBantuanController::class, 'update'])->name('program.update');
        Route::delete('/program-bantuan/{id}', [ProgramBantuanController::class, 'destroy'])->name('program.destroy');

        Route::get('/validasi-usulan', [ValidasiUsulanController::class, 'index'])->name('validasi');
        Route::get('/validasi-usulan/count', [ValidasiUsulanController::class, 'count'])->name('validasi.count');
        Route::post('/validasi-usulan', [ValidasiUsulanController::class, 'store'])->name('validasi.store');
        Route::patch('/validasi-usulan/{id}/approve', [ValidasiUsulanController::class, 'approve'])->name('validasi.approve');
        Route::patch('/validasi-usulan/{id}/reject', [ValidasiUsulanController::class, 'reject'])->name('validasi.reject');

        Route::get('/cetak-laporan', [LaporanController::class, 'index'])->name('laporan');
        Route::get('/cetak-laporan/print', [LaporanController::class, 'print'])->name('laporan.print');
        Route::get('/cetak-laporan/export', [LaporanController::class, 'export'])->name('laporan.export');

        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
        Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfile'])->name('pengaturan.profile.update');
        Route::put('/pengaturan/keamanan', [PengaturanController::class, 'updateSecurity'])->name('pengaturan.security.update');
        Route::post('/pengaturan/carousel', [PengaturanController::class, 'storeSlide'])->name('pengaturan.slide.store');
        Route::put('/pengaturan/carousel/{id}', [PengaturanController::class, 'updateSlide'])->name('pengaturan.slide.update');
        Route::delete('/pengaturan/carousel/{id}', [PengaturanController::class, 'destroySlide'])->name('pengaturan.slide.destroy');
    });

    Route::get('/dashboard/rt', [DashboardController::class, 'rt'])->middleware('role:rt')->name('dashboard.rt');
    Route::get('/dashboard/rw', [DashboardController::class, 'rw'])->middleware('role:rw')->name('dashboard.rw');

    Route::middleware(['role:rt,rw'])->group(function () {
        Route::get('/dashboard/warga', [WargaController::class, 'wilayahIndex'])->name('dashboard.warga');
        Route::post('/dashboard/warga', [WargaController::class, 'wilayahStore'])->name('dashboard.warga.store');
        Route::put('/dashboard/warga/{id}', [WargaController::class, 'wilayahUpdate'])->name('dashboard.warga.update');
        Route::delete('/dashboard/warga/{id}', [WargaController::class, 'wilayahDestroy'])->name('dashboard.warga.destroy');
    });
});
