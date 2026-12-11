<?php

namespace App\Http\Controllers;

use App\Models\UsulanBantuan;
use App\Models\Warga;
use App\Services\PengunjungWebsiteService;
use App\Services\StatistikPublikService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function adminDashboard(
        StatistikPublikService $statistics,
        PengunjungWebsiteService $visitors
    )
    {
        $snapshot = $this->dashboardSnapshot($statistics);
        $visitorStats = $visitors->ringkas();

        return view(
            'dashboards.admin.index',
            [
                'title' => 'Dashboard Utama | SIDKES',
                'stats' => $snapshot['stats'],
                'chartData' => $snapshot['chartData'],
                'visitorStats' => $visitorStats,
            ]
        );
    }

    public function dashboardData(
        StatistikPublikService $statistics,
        PengunjungWebsiteService $visitors
    ): JsonResponse
    {
        return response()->json(array_merge(
            $this->dashboardSnapshot($statistics),
            ['visitorStats' => $visitors->ringkas()]
        ));
    }

    public function adminDataWarga()
    {
        return redirect()->route('admin.warga');
    }

    public function adminProgram()
    {
        return redirect()->route('admin.program');
    }

    public function adminValidasi()
    {
        return redirect()->route('admin.validasi');
    }

    public function adminLaporan()
    {
        return redirect()->route('admin.laporan');
    }

    public function adminPengaturan()
    {
        return redirect()->route('admin.pengaturan');
    }

    public function rt(): View
    {
        $user = Auth::user();
        $wilayah = $user?->pengurus;
        $kodeWilayah = $wilayah?->kode_wilayah;

        $wargaQuery = Warga::query();
        $usulanQuery = UsulanBantuan::query();

        if ($kodeWilayah) {
            $wargaQuery->where(
                'alamat_rt',
                'like',
                '%' . $kodeWilayah . '%'
            );
            $usulanQuery->where(
                'pengusul_rt',
                'like',
                '%' . $kodeWilayah . '%'
            );
        } else {
            $wargaQuery->whereRaw('1 = 0');
            $usulanQuery->whereRaw('1 = 0');
        }

        $stats = $this->wilayahStats($wargaQuery, $usulanQuery);
        $recentUsulan = (clone $usulanQuery)
            ->with(['warga', 'bantuan'])
            ->orderByDesc('created_at')
            ->orderByDesc('tanggal_usulan')
            ->orderByDesc('id_usulan')
            ->limit(8)
            ->get();

        return view('dashboards.rt', compact(
            'wilayah',
            'stats',
            'recentUsulan'
        ));
    }

    public function rw(): View
    {
        $user = Auth::user();
        $wilayah = $user?->pengurus;

        $stats = $this->wilayahStats(
            Warga::query(),
            UsulanBantuan::query()
        );

        $recentUsulan = UsulanBantuan::with([
            'warga',
            'bantuan',
        ])
            ->orderByDesc('created_at')
            ->orderByDesc('tanggal_usulan')
            ->orderByDesc('id_usulan')
            ->limit(10)
            ->get();

        return view('dashboards.rw', compact(
            'wilayah',
            'stats',
            'recentUsulan'
        ));
    }

    public function warga()
    {
        return redirect()->route('dashboard.rw');
    }

    private function wilayahStats($wargaQuery, $usulanQuery): array
    {
        return [
            'totalWarga' => (clone $wargaQuery)->count(),
            'pending' => (clone $usulanQuery)
                ->where('status', 'Pending')
                ->count(),
            'disetujui' => (clone $usulanQuery)
                ->where('status', 'Disetujui')
                ->count(),
            'ditolak' => (clone $usulanQuery)
                ->where('status', 'Ditolak')
                ->count(),
        ];
    }

    private function dashboardSnapshot(StatistikPublikService $statistics): array
    {
        $snapshot = $statistics->snapshot();

        return [
            'stats' => $snapshot['stats'],
            'chartData' => $this->dashboardChartData(
                $snapshot['chartData']['wilayah'] ?? []
            ),
            'updatedAt' => $snapshot['updatedAt'],
        ];
    }

    private function dashboardChartData(array $wilayahChart): array
    {
        return [
            'labels' => $wilayahChart['labels'] ?? [],
            'datasets' => [
                [
                    'label' => 'Jumlah Warga',
                    'data' => $wilayahChart['warga'] ?? [],
                    'borderColor' => '#0d47a1',
                    'backgroundColor' => 'rgba(13, 71, 161, 0.16)',
                    'fill' => true,
                ],
                [
                    'label' => 'Penerima Bantuan',
                    'data' => $wilayahChart['penerima'] ?? [],
                    'borderColor' => '#2e7d32',
                    'backgroundColor' => 'rgba(46, 125, 50, 0.12)',
                    'fill' => true,
                ],
            ],
        ];
    }
}
