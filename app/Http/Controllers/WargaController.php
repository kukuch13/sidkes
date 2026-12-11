<?php

namespace App\Http\Controllers;

use App\Models\PengurusWilayah;
use App\Models\Warga;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WargaController extends Controller
{
    public function index(Request $request): View
    {
        $title = 'Data Warga (DTKS) | Admin SIDKES';
        $search = trim((string) $request->input('search', ''));
        $rt = trim((string) $request->input('rt', ''));
        $status = trim((string) $request->input('status', ''));

        $wargas = Warga::query()
            ->with(['pengusul', 'validator'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('nama_lengkap', 'like', '%' . $search . '%')
                        ->orWhere('nik', 'like', '%' . $search . '%')
                        ->orWhere('no_kk', 'like', '%' . $search . '%');
                });
            })
            ->when($rt !== '', function (Builder $query) use ($rt) {
                $query->where('alamat_rt', 'like', '%' . $rt . '%');
            })
            ->when(in_array($status, $this->validationStatuses(), true), function (Builder $query) use ($status) {
                $query->where('status_validasi', $status);
            })
            ->orderByRaw("CASE WHEN status_validasi = 'Pending' THEN 1 WHEN status_validasi = 'Ditolak' THEN 2 ELSE 3 END")
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.admin.data-warga', compact(
            'title',
            'wargas',
            'search',
            'rt',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->adminValidated($request);

        Warga::create(array_merge($validated, [
            'status_validasi' => 'Disetujui',
            'sumber_data' => 'Admin Desa',
            'id_validator' => Auth::id(),
            'tanggal_validasi' => now(),
        ]));

        return redirect()
            ->route('admin.warga')
            ->with('success', 'Data warga berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $warga = Warga::findOrFail($id);
        $validated = $this->adminValidated($request, $warga);

        $warga->update(array_merge($validated, [
            'status_validasi' => 'Disetujui',
            'sumber_data' => 'Admin Desa',
            'id_validator' => Auth::id(),
            'tanggal_validasi' => now(),
            'alasan_penolakan' => null,
        ]));

        return redirect()
            ->route('admin.warga')
            ->with('success', 'Data warga berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $warga = Warga::findOrFail($id);
        $warga->delete();

        return redirect()
            ->route('admin.warga')
            ->with('success', 'Data warga berhasil dihapus.');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file_excel' => 'required|mimes:csv,txt,xlsx,xls|max:2048',
        ]);

        $file = $request->file('file_excel');
        $path = $file->getRealPath();
        $data = array_map('str_getcsv', file($path));
        array_shift($data);

        $imported = 0;
        foreach ($data as $row) {
            if (count($row) < 5) {
                continue;
            }

            $noKk = trim((string) $row[0]);
            $nik = trim((string) $row[1]);
            $namaLengkap = trim((string) $row[2]);
            $alamatRt = trim((string) $row[3]);
            $statusEkonomi = trim((string) $row[4]);

            if ($nik === '') {
                continue;
            }

            Warga::updateOrCreate(
                ['nik' => $nik],
                [
                    'no_kk' => $noKk,
                    'nama_lengkap' => $namaLengkap,
                    'alamat_rt' => $alamatRt,
                    'status_ekonomi' => $statusEkonomi,
                    'status_validasi' => 'Disetujui',
                    'sumber_data' => 'Admin Desa',
                    'id_validator' => Auth::id(),
                    'tanggal_validasi' => now(),
                    'alasan_penolakan' => null,
                ]
            );
            $imported++;
        }

        return redirect()
            ->route('admin.warga')
            ->with('success', "Berhasil mengimpor {$imported} data warga dari file.");
    }

    public function validationIndex(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $wargas = Warga::query()
            ->with(['pengusul', 'validator'])
            ->where('status_validasi', 'Pending')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('nama_lengkap', 'like', '%' . $search . '%')
                        ->orWhere('nik', 'like', '%' . $search . '%')
                        ->orWhere('no_kk', 'like', '%' . $search . '%')
                        ->orWhere('alamat_rt', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('tanggal_pengajuan')
            ->orderByDesc('created_at')
            ->orderByDesc('id_warga')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.admin.validasi-warga', compact(
            'wargas',
            'search'
        ));
    }

    public function pendingCount(): JsonResponse
    {
        return response()->json([
            'count' => Warga::where('status_validasi', 'Pending')->count(),
            'updatedAt' => now()->toIso8601String(),
        ]);
    }

    public function approve(int $id): RedirectResponse
    {
        $warga = Warga::where('status_validasi', 'Pending')
            ->findOrFail($id);

        $warga->update([
            'status_validasi' => 'Disetujui',
            'id_validator' => Auth::id(),
            'tanggal_validasi' => now(),
            'alasan_penolakan' => null,
        ]);

        return redirect()
            ->route('admin.warga.validation')
            ->with('success', 'Data warga disetujui dan masuk ke DTKS aktif.');
    }

    public function reject(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_penolakan' => [
                'required',
                'string',
                'max:1000',
            ],
        ]);

        $warga = Warga::where('status_validasi', 'Pending')
            ->findOrFail($id);

        $warga->update([
            'status_validasi' => 'Ditolak',
            'id_validator' => Auth::id(),
            'tanggal_validasi' => now(),
            'alasan_penolakan' => trim($validated['alasan_penolakan']),
        ]);

        return redirect()
            ->route('admin.warga.validation')
            ->with('success', 'Data warga ditolak dan alasan dikirim ke pengusul.');
    }

    public function wilayahIndex(Request $request): View
    {
        $wilayah = $this->currentWilayah();
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));

        $wargas = $this->wilayahQuery($wilayah)
            ->with(['pengusul', 'validator'])
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('nama_lengkap', 'like', '%' . $search . '%')
                        ->orWhere('nik', 'like', '%' . $search . '%')
                        ->orWhere('no_kk', 'like', '%' . $search . '%');
                });
            })
            ->when(in_array($status, $this->validationStatuses(), true), function (Builder $query) use ($status) {
                $query->where('status_validasi', $status);
            })
            ->orderByRaw("CASE WHEN status_validasi = 'Pending' THEN 1 WHEN status_validasi = 'Ditolak' THEN 2 ELSE 3 END")
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        $rtOptions = $wilayah?->jenis === 'RW'
            ? PengurusWilayah::where('jenis', 'RT')
                ->where('status', 'Aktif')
                ->orderBy('nomor_wilayah')
                ->get()
            : collect();

        return view('dashboards.wilayah-warga', compact(
            'wilayah',
            'wargas',
            'search',
            'status',
            'rtOptions'
        ));
    }

    public function wilayahStore(Request $request): RedirectResponse
    {
        $wilayah = $this->currentWilayah();

        if (! $wilayah) {
            return back()->withErrors([
                'wilayah' => 'Akun belum terhubung dengan master wilayah Ketua RT/RW.',
            ]);
        }

        $validated = $this->wilayahValidated($request);
        $this->ensureWilayahAddress($validated['alamat_rt'], $wilayah);

        Warga::create(array_merge($validated, [
            'status_validasi' => 'Pending',
            'sumber_data' => 'Ketua ' . $wilayah->jenis,
            'id_pengusul' => Auth::id(),
            'tanggal_pengajuan' => now(),
            'id_validator' => null,
            'tanggal_validasi' => null,
            'alasan_penolakan' => null,
        ]));

        return redirect()
            ->route('dashboard.warga')
            ->with('success', 'Data warga berhasil dikirim dan menunggu validasi admin desa.');
    }

    public function wilayahUpdate(Request $request, int $id): RedirectResponse
    {
        $wilayah = $this->currentWilayah();
        $warga = $this->wilayahQuery($wilayah)
            ->where('id_pengusul', Auth::id())
            ->findOrFail($id);

        if (! in_array($warga->status_validasi, ['Pending', 'Ditolak'], true)) {
            return back()->withErrors([
                'warga' => 'Data yang sudah disetujui tidak dapat diubah oleh Ketua RT/RW.',
            ]);
        }

        $validated = $this->wilayahValidated($request, $warga);
        $this->ensureWilayahAddress($validated['alamat_rt'], $wilayah);

        $warga->update(array_merge($validated, [
            'status_validasi' => 'Pending',
            'sumber_data' => 'Ketua ' . ($wilayah?->jenis ?? 'Wilayah'),
            'id_pengusul' => Auth::id(),
            'tanggal_pengajuan' => now(),
            'id_validator' => null,
            'tanggal_validasi' => null,
            'alasan_penolakan' => null,
        ]));

        return redirect()
            ->route('dashboard.warga')
            ->with('success', 'Perubahan data dikirim ulang untuk validasi admin desa.');
    }

    public function wilayahDestroy(int $id): RedirectResponse
    {
        $warga = $this->wilayahQuery($this->currentWilayah())
            ->where('id_pengusul', Auth::id())
            ->findOrFail($id);

        if (! in_array($warga->status_validasi, ['Pending', 'Ditolak'], true)) {
            return back()->withErrors([
                'warga' => 'Data yang sudah disetujui tidak dapat dihapus oleh Ketua RT/RW.',
            ]);
        }

        $warga->delete();

        return redirect()
            ->route('dashboard.warga')
            ->with('success', 'Data pengajuan warga berhasil dihapus.');
    }

    private function adminValidated(Request $request, ?Warga $existing = null): array
    {
        $nikRule = Rule::unique('tb_warga', 'nik');

        if ($existing) {
            $nikRule->ignore($existing->id_warga, 'id_warga');
        }

        $validated = $request->validate([
            'no_kk' => ['required', 'string', 'max:16'],
            'nik' => ['required', 'string', 'max:16', $nikRule],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'alamat_rt' => ['required', 'string', 'max:255'],
            'status_ekonomi' => ['required', Rule::in($this->economicStatuses())],
            'status_perkawinan' => ['nullable', Rule::in($this->maritalStatuses())],
            'jumlah_tanggungan' => ['nullable', 'integer', 'min:0', 'max:30'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'penghasilan_bulanan' => ['nullable', 'integer', 'min:0'],
            'kepemilikan_rumah' => ['nullable', Rule::in($this->homeOwnershipStatuses())],
            'kondisi_rumah' => ['nullable', Rule::in($this->homeConditionStatuses())],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'catatan_dtks' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($existing) {
            foreach ([
                'jenis_kelamin',
                'tanggal_lahir',
                'status_perkawinan',
                'jumlah_tanggungan',
                'pekerjaan',
                'penghasilan_bulanan',
                'kepemilikan_rumah',
                'kondisi_rumah',
                'nomor_telepon',
                'catatan_dtks',
            ] as $field) {
                if (! array_key_exists($field, $validated)) {
                    $validated[$field] = $existing->{$field};
                }
            }
        }

        return $validated;
    }

    private function wilayahValidated(Request $request, ?Warga $existing = null): array
    {
        $nikRule = Rule::unique('tb_warga', 'nik');

        if ($existing) {
            $nikRule->ignore($existing->id_warga, 'id_warga');
        }

        return $request->validate([
            'no_kk' => ['required', 'digits:16'],
            'nik' => ['required', 'digits:16', $nikRule],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'alamat_rt' => ['required', 'string', 'max:255'],
            'status_ekonomi' => ['required', Rule::in($this->economicStatuses())],
            'status_perkawinan' => ['required', Rule::in($this->maritalStatuses())],
            'jumlah_tanggungan' => ['required', 'integer', 'min:0', 'max:30'],
            'pekerjaan' => ['required', 'string', 'max:100'],
            'penghasilan_bulanan' => ['required', 'integer', 'min:0'],
            'kepemilikan_rumah' => ['required', Rule::in($this->homeOwnershipStatuses())],
            'kondisi_rumah' => ['required', Rule::in($this->homeConditionStatuses())],
            'nomor_telepon' => ['nullable', 'string', 'max:20'],
            'catatan_dtks' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function currentWilayah(): ?PengurusWilayah
    {
        return Auth::user()?->pengurus;
    }

    private function wilayahQuery(?PengurusWilayah $wilayah): Builder
    {
        $query = Warga::query();

        if (! $wilayah) {
            return $query->whereRaw('1 = 0');
        }

        return $query->where(
            'alamat_rt',
            'like',
            '%' . $wilayah->kode_wilayah . '%'
        );
    }

    private function ensureWilayahAddress(
        string $address,
        PengurusWilayah $wilayah
    ): void {
        if (stripos($address, $wilayah->kode_wilayah) === false) {
            throw ValidationException::withMessages([
                'alamat_rt' => 'Alamat wajib mencantumkan wilayah ' . $wilayah->kode_wilayah . '.',
            ]);
        }
    }

    private function validationStatuses(): array
    {
        return ['Pending', 'Disetujui', 'Ditolak'];
    }

    private function economicStatuses(): array
    {
        return ['Sangat Miskin', 'Miskin', 'Rentan Miskin'];
    }

    private function maritalStatuses(): array
    {
        return ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
    }

    private function homeOwnershipStatuses(): array
    {
        return ['Milik Sendiri', 'Kontrak / Sewa', 'Menumpang', 'Lainnya'];
    }

    private function homeConditionStatuses(): array
    {
        return ['Layak', 'Tidak Layak', 'Rusak Ringan', 'Rusak Berat'];
    }
}
