<?php

namespace App\Http\Controllers;

use App\Models\BerandaSlide;
use App\Models\Warga;
use App\Services\PengunjungWebsiteService;
use App\Services\StatistikPublikService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class BerandaController extends Controller {
    public function index(
        Request $request,
        StatistikPublikService $statistics,
        PengunjungWebsiteService $visitors
    )
    {
        $snapshot = $statistics->snapshot();
        $visitorStats = $visitors->catatDanRingkas($request);
        $slides = Schema::hasTable('tb_beranda_slides')
            ? BerandaSlide::aktif()->get()
            : collect();
        $searchTerm = trim((string) $request->query('nik', ''));
        $searchResult = null;
        $statusHistory = collect();
        $searchMessage = null;

        if ($searchTerm !== '') {
            if (! preg_match('/^\d{8,16}$/', $searchTerm)) {
                $searchMessage = 'NIK atau Nomor KK harus berupa 8 sampai 16 digit angka.';
            } else {
                $searchResult = Warga::query()
                    ->where(function ($query) use ($searchTerm): void {
                        $query->where('nik', $searchTerm)
                            ->orWhere('no_kk', $searchTerm);
                    })
                    ->first();

                if ($searchResult) {
                    $statusHistory = $searchResult
                        ->usulanBantuan()
                        ->with('bantuan')
                        ->orderByDesc('created_at')
                        ->orderByDesc('tanggal_usulan')
                        ->orderByDesc('id_usulan')
                        ->get();
                } else {
                    $searchMessage = 'Data warga dengan NIK atau Nomor KK tersebut belum ditemukan.';
                }
            }
        }

        return view('beranda', array_merge(
            [
                'title' => 'SIDKES | Desa Kemurang Wetan',
                'searchTerm' => $searchTerm,
                'searchResult' => $searchResult,
                'statusHistory' => $statusHistory,
                'searchMessage' => $searchMessage,
                'visitorStats' => $visitorStats,
                'slides' => $slides,
            ],
            $snapshot
        ));
    }
}
