<?php

namespace App\Http\Controllers;

use App\Models\PengurusWilayah;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengurusWilayahController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $jenis = (string) $request->input('jenis', '');
        $status = (string) $request->input('status', '');

        $pengurus = PengurusWilayah::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_ketua', 'like', '%' . $search . '%')
                        ->orWhere('nomor_wilayah', 'like', '%' . $search . '%')
                        ->orWhere('nik', 'like', '%' . $search . '%')
                        ->orWhere('no_hp', 'like', '%' . $search . '%')
                        ->orWhereHas('user', function ($userQuery) use ($search) {
                            $userQuery->where('username', 'like', '%' . $search . '%');
                        });
                });
            })
            ->when(in_array($jenis, ['RT', 'RW'], true), function ($query) use ($jenis) {
                $query->where('jenis', $jenis);
            })
            ->when(in_array($status, ['Aktif', 'Nonaktif'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderByRaw("CASE WHEN jenis = 'RT' THEN 1 ELSE 2 END")
            ->orderBy('nomor_wilayah')
            ->orderBy('nama_ketua')
            ->paginate(10)
            ->withQueryString();

        return view('dashboards.admin.pengurus-wilayah', compact(
            'pengurus',
            'search',
            'jenis',
            'status'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $username = $validated['username'];
        $password = $validated['password'];
        $masterData = $validated;
        unset($masterData['username'], $masterData['password']);

        DB::transaction(function () use (
            $username,
            $password,
            $masterData
        ): void {
            $user = User::create([
                'username' => $username,
                'nama_lengkap' => $masterData['nama_ketua'],
                'password' => Hash::make($password),
                'role' => strtolower($masterData['jenis']),
            ]);

            $masterData['id_user'] = $user->id_user;
            PengurusWilayah::create($masterData);
        });

        return redirect()
            ->route('admin.pengurus-wilayah')
            ->with('success', 'Data Ketua RT/RW dan akun login berhasil dibuat.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $pengurus = PengurusWilayah::with('user')->findOrFail($id);
        $validated = $this->validated($request, $pengurus);

        $username = $validated['username'];
        $password = $validated['password'] ?? null;
        $masterData = $validated;
        unset($masterData['username'], $masterData['password']);

        DB::transaction(function () use (
            $pengurus,
            $username,
            $password,
            $masterData
        ): void {
            $user = $pengurus->user;

            if (! $user) {
                $user = User::create([
                    'username' => $username,
                    'nama_lengkap' => $masterData['nama_ketua'],
                    'password' => Hash::make((string) $password),
                    'role' => strtolower($masterData['jenis']),
                ]);
            } else {
                $user->update([
                    'username' => $username,
                    'nama_lengkap' => $masterData['nama_ketua'],
                    'role' => strtolower($masterData['jenis']),
                ]);

                if ($password) {
                    $user->update([
                        'password' => Hash::make($password),
                    ]);
                }
            }

            $masterData['id_user'] = $user->id_user;
            $pengurus->update($masterData);
        });

        return redirect()
            ->route('admin.pengurus-wilayah')
            ->with('success', 'Data Ketua RT/RW dan akun login berhasil diperbarui.');
    }

    public function resetPassword(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $pengurus = PengurusWilayah::with('user')->findOrFail($id);

        if (! $pengurus->user) {
            return back()->withErrors([
                'akun' => 'Data ini belum memiliki akun login. Edit data Ketua RT/RW dan buat akunnya terlebih dahulu.',
            ]);
        }

        $pengurus->user->update([
            'password' => Hash::make($validated['password_baru']),
        ]);

        return redirect()
            ->route('admin.pengurus-wilayah')
            ->with('success', 'Password akun ' . $pengurus->kode_wilayah . ' berhasil di-reset.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $pengurus = PengurusWilayah::with('user')->findOrFail($id);

        DB::transaction(function () use ($pengurus): void {
            $pengurus->user?->delete();
            $pengurus->delete();
        });

        return redirect()
            ->route('admin.pengurus-wilayah')
            ->with('success', 'Data Ketua RT/RW dan akun loginnya berhasil dihapus.');
    }

    private function validated(
        Request $request,
        ?PengurusWilayah $existing = null
    ): array {
        $request->merge([
            'nomor_wilayah' => $this->normalizeNomor(
                $request->input('nomor_wilayah')
            ),
        ]);

        $accountUser = $existing?->user;

        $nomorRule = Rule::unique(
            'tb_pengurus_wilayah',
            'nomor_wilayah'
        )->where(
            fn ($query) => $query->where(
                'jenis',
                $request->input('jenis')
            )
        );

        if ($existing) {
            $nomorRule->ignore(
                $existing->id_pengurus,
                'id_pengurus'
            );
        }

        $nikRule = Rule::unique(
            'tb_pengurus_wilayah',
            'nik'
        );

        if ($existing) {
            $nikRule->ignore(
                $existing->id_pengurus,
                'id_pengurus'
            );
        }

        $usernameRule = Rule::unique(
            'tb_users',
            'username'
        );

        if ($accountUser) {
            $usernameRule->ignore(
                $accountUser->id_user,
                'id_user'
            );
        }

        $passwordRules = [
            'nullable',
            'string',
            'min:8',
            'confirmed',
        ];

        if (! $accountUser) {
            $passwordRules[0] = 'required';
        }

        return $request->validate([
            'jenis' => [
                'required',
                Rule::in(['RT', 'RW']),
            ],
            'nomor_wilayah' => [
                'required',
                'string',
                'max:20',
                $nomorRule,
            ],
            'nama_ketua' => [
                'required',
                'string',
                'max:150',
            ],
            'nik' => [
                'nullable',
                'digits:16',
                $nikRule,
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
            ],
            'alamat' => [
                'nullable',
                'string',
                'max:255',
            ],
            'status' => [
                'required',
                Rule::in(['Aktif', 'Nonaktif']),
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                $usernameRule,
            ],
            'password' => $passwordRules,
        ]);
    }

    private function normalizeNomor(?string $nomor): string
    {
        $nomor = trim((string) $nomor);

        if (
            $nomor !== ''
            && ctype_digit($nomor)
            && strlen($nomor) < 2
        ) {
            return str_pad(
                $nomor,
                2,
                '0',
                STR_PAD_LEFT
            );
        }

        return strtoupper($nomor);
    }
}

