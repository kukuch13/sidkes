<?php

namespace App\Services;

use App\Models\ProgramBantuan;
use App\Models\UsulanBantuan;
use App\Models\Warga;
use Illuminate\Support\Collection;

class StatistikPublikService
{
    /**
     * Mengambil snapshot agregat yang aman ditampilkan pada halaman publik.
     *
     * Semua angka di sini dibaca ulang dari database setiap kali endpoint
     * dipanggil. Halaman statistik kemudian melakukan polling berkala agar
     * perubahan validasi/penyaluran terlihat tanpa refresh manual.
     */
    public function snapshot(): array
    {
        $warga = Warga::disetujui()->get(['alamat_rt']);
        $usulan = UsulanBantuan::query()
            ->get([
                'id_bantuan',
                'pengusul_rt',
                'status',
                'tanggal_penyaluran',
            ]);

        $programs = ProgramBantuan::query()
            ->orderBy('nama_program')
            ->get([
                'id_bantuan',
                'nama_program',
                'kuota',
                'terisi',
                'status',
            ]);

        $penyaluran = $usulan
            ->filter(fn (UsulanBantuan $item): bool =>
                $item->status === 'Disetujui'
                && filled($item->tanggal_penyaluran)
            );

        $programStats = $programs
            ->map(function (ProgramBantuan $program): array {
                $kuota = max((int) $program->kuota, 0);
                $terisi = max((int) $program->terisi, 0);

                return [
                    'id' => (int) $program->id_bantuan,
                    'label' => $program->nama_program,
                    'value' => $terisi,
                    'quota' => $kuota,
                    'status' => $program->status,
                    'progress' => $kuota > 0
                        ? min(100, round(($terisi / $kuota) * 100, 1))
                        : 0,
                ];
            })
            ->values()
            ->all();

        $wargaByWilayah = $this->countByWilayah(
            $warga->pluck('alamat_rt')
        );
        $penerimaByWilayah = $this->countByWilayah(
            $penyaluran->pluck('pengusul_rt')
        );

        $labels = $wargaByWilayah
            ->keys()
            ->merge($penerimaByWilayah->keys())
            ->filter()
            ->unique()
            ->sort()
            ->values();

        $wilayahStats = $labels
            ->map(fn (string $label): array => [
                'label' => $label,
                'warga' => (int) ($wargaByWilayah[$label] ?? 0),
                'penerima' => (int) ($penerimaByWilayah[$label] ?? 0),
            ])
            ->all();

        $programLabels = array_column($programStats, 'label');
        $programValues = array_column($programStats, 'value');

        return [
            'stats' => [
                'totalWarga' => $warga->count(),
                'penerimaAktif' => $penyaluran->count(),
                'pendingUsulan' => $usulan
                    ->where('status', 'Pending')
                    ->count(),
                'programAktif' => $programs
                    ->where('status', 'Aktif')
                    ->count(),
            ],
            'programStats' => $programStats,
            'wilayahStats' => $wilayahStats,
            'chartData' => [
                'program' => [
                    'labels' => $programLabels,
                    'values' => $programValues,
                ],
                'wilayah' => [
                    'labels' => $labels->all(),
                    'warga' => array_column($wilayahStats, 'warga'),
                    'penerima' => array_column($wilayahStats, 'penerima'),
                ],
            ],
            'updatedAt' => now()->toIso8601String(),
        ];
    }

    private function countByWilayah(Collection $values): Collection
    {
        return $values
            ->map(fn ($value): ?string => $this->normalizeWilayah($value))
            ->filter()
            ->countBy()
            ->sortKeys();
    }

    /**
     * Menyamakan format "RT 01", "RT 01 / RW 01", dan alamat lengkap
     * agar data warga serta data usulan bisa dibandingkan pada grafik.
     */
    private function normalizeWilayah(?string $value): ?string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return null;
        }

        $value = strtoupper((string) preg_replace('/\s+/', ' ', $value));
        $rt = null;
        $rw = null;

        if (preg_match('~\bRT\s*[/:-]?\s*0*(\d{1,3})\b~', $value, $match)) {
            $rt = 'RT ' . str_pad($match[1], 2, '0', STR_PAD_LEFT);
        }

        if (preg_match('~\bRW\s*[/:-]?\s*0*(\d{1,3})\b~', $value, $match)) {
            $rw = 'RW ' . str_pad($match[1], 2, '0', STR_PAD_LEFT);
        }

        if ($rt && $rw) {
            return $rt . ' / ' . $rw;
        }

        return $rt ?? $rw ?? $value;
    }
}
