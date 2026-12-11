<?php

namespace App\Http\Controllers;

use App\Models\ProgramBantuan;
use App\Models\Pengaturan;
use App\Models\UsulanBantuan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);

        $rows = $this->distributionQuery($filters)->get();

        $summary = $this->summarize($rows);

        $programs = ProgramBantuan::orderBy(
            'nama_program'
        )->get();

        $rtOptions = UsulanBantuan::query()
            ->whereNotNull('pengusul_rt')
            ->where('pengusul_rt', '<>', '')
            ->select('pengusul_rt')
            ->distinct()
            ->orderBy('pengusul_rt')
            ->pluck('pengusul_rt');

        return view(
            'dashboards.admin.cetak-laporan',
            compact(
                'filters',
                'rows',
                'summary',
                'programs',
                'rtOptions'
            )
        );
    }

    public function print(Request $request): View
    {
        $filters = $this->filters($request);

        $rows = $this->distributionQuery($filters)->get();

        $summary = $this->summarize($rows);

        return view(
            'dashboards.admin.laporan-bantuan-print',
            [
                'filters' => $filters,
                'rows' => $rows,
                'summary' => $summary,
                'printedAt' => now(),
                'siteSettings' => Pengaturan::current(),
            ]
        );
    }

    public function export(
        Request $request
    ): StreamedResponse {
        $filters = $this->filters($request);

        $rows = $this->distributionQuery($filters)->get();

        $filename = 'rekap-bantuan-'
            . now()->format('Ymd_His')
            . '.csv';

        return response()->streamDownload(
            function () use ($rows): void {
                $handle = fopen('php://output', 'w');

                // BOM agar karakter Bahasa Indonesia terbaca baik di Excel.
                fwrite($handle, "\xEF\xBB\xBF");

                fputcsv($handle, [
                    'No',
                    'Tanggal & Waktu Penyaluran (WIB)',
                    'Nama Program',
                    'Sumber Dana',
                    'Periode',
                    'NIK',
                    'Nama Warga',
                    'Alamat / RT',
                    'Status Ekonomi',
                    'Pengusul RT/RW',
                    'Keterangan',
                    'Status',
                ], ';');

                foreach ($rows as $index => $row) {
                    fputcsv($handle, [
                        $index + 1,
                        $row->tanggal_penyaluran?->format(
                            'd-m-Y H:i'
                        ) . ($row->tanggal_penyaluran ? ' WIB' : ''),
                        $row->bantuan?->nama_program ?? '-',
                        $row->bantuan?->sumber_dana ?? '-',
                        $row->bantuan?->periode_tahun ?? '-',
                        $row->warga?->nik ?? '-',
                        $row->warga?->nama_lengkap ?? '-',
                        $row->warga?->alamat_rt ?? '-',
                        $row->warga?->status_ekonomi ?? '-',
                        $row->pengusul_rt,
                        $row->keterangan ?? '-',
                        $row->status,
                    ], ';');
                }

                fclose($handle);
            },
            $filename,
            [
                'Content-Type' =>
                    'text/csv; charset=UTF-8',
                'Content-Disposition' =>
                    'attachment; filename="' . $filename . '"',
            ]
        );
    }

    private function filters(Request $request): array
    {
        return [
            'jenis' => $request->input(
                'jenis',
                'nominatif'
            ),
            'periode' => trim((string) $request->input(
                'periode',
                ''
            )),
            'id_bantuan' => trim((string) $request->input(
                'id_bantuan',
                ''
            )),
            'pengusul_rt' => trim((string) $request->input(
                'pengusul_rt',
                ''
            )),
            'penandatangan' => $request->input(
                'penandatangan',
                'Kepala Desa Kemurang Wetan'
            ),
        ];
    }

    private function distributionQuery(
        array $filters
    ): Builder {
        $query = UsulanBantuan::with([
            'warga',
            'bantuan',
        ])
            ->where('status', 'Disetujui')
            ->whereNotNull('tanggal_penyaluran');

        if ($filters['id_bantuan'] !== '') {
            $query->where(
                'id_bantuan',
                $filters['id_bantuan']
            );
        }

        if ($filters['pengusul_rt'] !== '') {
            $query->where(
                'pengusul_rt',
                $filters['pengusul_rt']
            );
        }

        if (preg_match(
            '/^\\d{4}-\\d{2}$/',
            $filters['periode']
        )) {
            [$year, $month] = array_map(
                'intval',
                explode('-', $filters['periode'])
            );

            $query
                ->whereYear(
                    'tanggal_penyaluran',
                    $year
                )
                ->whereMonth(
                    'tanggal_penyaluran',
                    $month
                );
        }

        return $query
            ->orderByDesc('tanggal_penyaluran')
            ->orderByDesc('id_usulan');
    }

    private function summarize(Collection $rows): Collection
    {
        return $rows
            ->groupBy(function ($row): string {
                return $row->bantuan?->nama_program
                    ?? 'Program Tidak Ditemukan';
            })
            ->map(function (
                Collection $items,
                string $program
            ): array {
                $first = $items->first();

                return [
                    'program' => $program,
                    'sumber_dana' =>
                        $first?->bantuan?->sumber_dana
                        ?? '-',
                    'periode_tahun' =>
                        $first?->bantuan?->periode_tahun
                        ?? '-',
                    'jumlah' => $items->count(),
                ];
            })
            ->values();
    }
}
