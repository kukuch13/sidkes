<?php

namespace App\Services;

use App\Models\PengunjungHarian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengunjungWebsiteService
{
    public function catatDanRingkas(Request $request): array
    {
        if (! $this->tersedia()) {
            return $this->kosong();
        }

        $today = now()->toDateString();
        $sessionKey = 'sidkes_pengunjung_' . $today;

        if (! $request->session()->has($sessionKey)) {
            DB::transaction(function () use ($today): void {
                $visit = PengunjungHarian::firstOrCreate(
                    ['tanggal' => $today],
                    ['jumlah' => 0]
                );

                $visit->increment('jumlah');
            });

            $request->session()->put($sessionKey, true);
        }

        return $this->ringkas();
    }

    public function ringkas(): array
    {
        if (! $this->tersedia()) {
            return $this->kosong();
        }

        $today = now()->toDateString();

        return [
            'hariIni' => (int) PengunjungHarian::query()
                ->whereDate('tanggal', $today)
                ->value('jumlah'),
            'total' => (int) PengunjungHarian::sum('jumlah'),
            'updatedAt' => now()->toIso8601String(),
        ];
    }

    private function tersedia(): bool
    {
        return Schema::hasTable('tb_pengunjung_harian');
    }

    private function kosong(): array
    {
        return [
            'hariIni' => 0,
            'total' => 0,
            'updatedAt' => now()->toIso8601String(),
        ];
    }
}
