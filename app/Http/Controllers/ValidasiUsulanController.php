<?php

namespace App\Http\Controllers;

use App\Models\ProgramBantuan;
use App\Models\PengurusWilayah;
use App\Models\UsulanBantuan;
use App\Models\Warga;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ValidasiUsulanController extends Controller
{
    public function count(): JsonResponse
    {
        return response()->json([
            'count' => UsulanBantuan::where(
                'status',
                'Pending'
            )->count(),
            'updatedAt' => now()->toIso8601String(),
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $usulans = UsulanBantuan::with([
            'warga',
            'bantuan',
        ])
            ->where('status', 'Pending')
            ->when($search !== '', function (
                Builder $query
            ) use ($search) {
                $query->where(function (
                    Builder $query
                ) use ($search) {
                    $query->where(
                        'pengusul_rt',
                        'like',
                        '%' . $search . '%'
                    )
                        ->orWhere(
                            'keterangan',
                            'like',
                            '%' . $search . '%'
                        )
                        ->orWhereHas(
                            'warga',
                            function (
                                Builder $wargaQuery
                            ) use ($search) {
                                $wargaQuery
                                    ->where(
                                        'nama_lengkap',
                                        'like',
                                        '%' . $search . '%'
                                    )
                                    ->orWhere(
                                        'nik',
                                        'like',
                                        '%' . $search . '%'
                                    );
                            }
                        );
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('tanggal_usulan')
            ->orderByDesc('id_usulan')
            ->paginate(10)
            ->withQueryString();

        $pendingCount = UsulanBantuan::where(
            'status',
            'Pending'
        )->count();

        $programs = ProgramBantuan::where(
            'status',
            'Aktif'
        )
            ->orderBy('nama_program')
            ->get();

        $wargaList = Warga::where(
            'status_validasi',
            'Disetujui'
        )
            ->orderBy('nama_lengkap')
            ->get();

        $wilayah = PengurusWilayah::where('status', 'Aktif')
            ->orderByRaw("CASE WHEN jenis = 'RT' THEN 1 ELSE 2 END")
            ->orderBy('nomor_wilayah')
            ->orderBy('nama_ketua')
            ->get();

        return view(
            'dashboards.admin.validasi-usulan',
            compact(
                'usulans',
                'pendingCount',
                'programs',
                'wargaList',
                'wilayah',
                'search'
            )
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_warga' => [
                'required',
                'integer',
                'exists:tb_warga,id_warga',
            ],
            'id_bantuan' => [
                'required',
                'integer',
                'exists:tb_bantuan,id_bantuan',
            ],
            'tanggal_usulan' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'pengusul_rt' => [
                'required',
                'string',
                'max:100',
            ],
            'keterangan' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $programAktif = ProgramBantuan::where(
            'status',
            'Aktif'
        )
            ->where(
                'id_bantuan',
                $validated['id_bantuan']
            )
            ->exists();

        if (! $programAktif) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_bantuan' =>
                        'Program bantuan tidak sedang aktif.',
                ]);
        }

        $wargaDisetujui = Warga::where(
            'id_warga',
            $validated['id_warga']
        )
            ->where('status_validasi', 'Disetujui')
            ->exists();

        if (! $wargaDisetujui) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_warga' =>
                        'Warga harus sudah lolos validasi DTKS terlebih dahulu.',
                ]);
        }

        $sudahAda = UsulanBantuan::where(
            'id_warga',
            $validated['id_warga']
        )
            ->where('status', 'Pending')
            ->exists();

        if ($sudahAda) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_warga' =>
                        'Warga tersebut masih memiliki usulan pending.',
                ]);
        }

        UsulanBantuan::create([
            'id_warga' => $validated['id_warga'],
            'id_bantuan' => $validated['id_bantuan'],
            'tanggal_usulan' => $validated['tanggal_usulan'],
            'pengusul_rt' => trim(
                $validated['pengusul_rt']
            ),
            'keterangan' => trim(
                $validated['keterangan']
            ),
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('admin.validasi')
            ->with(
                'success',
                'Usulan bantuan berhasil ditambahkan.'
            );
    }

    public function approve(
        Request $request,
        int $id
    ): RedirectResponse {
        $validated = $request->validate([
            'id_bantuan' => [
                'nullable',
                'integer',
                'exists:tb_bantuan,id_bantuan',
            ],
        ]);

        DB::transaction(function () use (
            $id,
            $validated
        ): void {
            $usulan = UsulanBantuan::lockForUpdate()
                ->findOrFail($id);

            if ($usulan->status !== 'Pending') {
                throw ValidationException::withMessages([
                    'usulan' =>
                        'Usulan ini sudah diproses sebelumnya.',
                ]);
            }

            if (! Warga::where('id_warga', $usulan->id_warga)
                ->where('status_validasi', 'Disetujui')
                ->exists()) {
                throw ValidationException::withMessages([
                    'usulan' =>
                        'Data warga belum disetujui pada validasi DTKS.',
                ]);
            }

            $programId = $validated['id_bantuan']
                ?? $usulan->id_bantuan;

            if (! $programId) {
                throw ValidationException::withMessages([
                    'id_bantuan' =>
                        'Pilih program bantuan sebelum menyetujui usulan.',
                ]);
            }

            $program = ProgramBantuan::lockForUpdate()
                ->findOrFail($programId);

            if ($program->status !== 'Aktif') {
                throw ValidationException::withMessages([
                    'id_bantuan' =>
                        'Program bantuan tersebut tidak aktif.',
                ]);
            }

            if ((int) $program->terisi >= (int) $program->kuota) {
                throw ValidationException::withMessages([
                    'kuota' =>
                        'Kuota program bantuan sudah penuh.',
                ]);
            }

            $now = now();

            $usulan->update([
                'id_bantuan' => $program->id_bantuan,
                'status' => 'Disetujui',
                'tanggal_validasi' => $now,
                'tanggal_penyaluran' => $now,
                'id_validator' => Auth::id(),
                'alasan_penolakan' => null,
            ]);

            $program->increment('terisi');
        });

        return redirect()
            ->route('admin.validasi')
            ->with(
                'success',
                'Usulan disetujui dan tercatat sebagai bantuan tersalurkan.'
            );
    }

    public function reject(
        Request $request,
        int $id
    ): RedirectResponse {
        $validated = $request->validate([
            'alasan_penolakan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $usulan = UsulanBantuan::findOrFail($id);

        if ($usulan->status !== 'Pending') {
            return back()->withErrors([
                'usulan' =>
                    'Usulan ini sudah diproses sebelumnya.',
            ]);
        }

        $usulan->update([
            'status' => 'Ditolak',
            'tanggal_validasi' => now(),
            'id_validator' => Auth::id(),
            'alasan_penolakan' =>
                $validated['alasan_penolakan'] ?? null,
        ]);

        return redirect()
            ->route('admin.validasi')
            ->with(
                'success',
                'Usulan berhasil ditolak.'
            );
    }
}
