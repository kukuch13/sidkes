<?php

namespace App\Http\Controllers;

use App\Models\BerandaSlide;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        $slides = Schema::hasTable('tb_beranda_slides')
            ? BerandaSlide::terurut()->get()
            : collect();

        return view(
            'dashboards.admin.pengaturan',
            [
                'title' => 'Pengaturan Sistem | SIDKES',
                'settings' => Pengaturan::current(),
                'slides' => $slides,
            ]
        );
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_aplikasi' => [
                'required',
                'string',
                'max:100',
            ],
            'nama_desa' => [
                'required',
                'string',
                'max:150',
            ],
            'kecamatan' => [
                'nullable',
                'string',
                'max:150',
            ],
            'kabupaten' => [
                'nullable',
                'string',
                'max:150',
            ],
            'nama_kepala_desa' => [
                'nullable',
                'string',
                'max:150',
            ],
            'deskripsi_desa' => [
                'nullable',
                'string',
                'max:2000',
            ],
            'alamat_desa' => [
                'nullable',
                'string',
                'max:255',
            ],
            'telepon_desa' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email_desa' => [
                'nullable',
                'email',
                'max:150',
            ],
            'jam_pelayanan' => [
                'nullable',
                'string',
                'max:255',
            ],
            'instagram_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'facebook_url' => [
                'nullable',
                'url',
                'max:255',
            ],
            'maps_url' => [
                'nullable',
                'string',
                'max:5000',
            ],
            'subjudul' => [
                'nullable',
                'string',
                'max:255',
            ],
            'icon_class' => [
                'required',
                'string',
                'max:100',
                'regex:/^bi-[a-z0-9-]+$/',
            ],
            'warna_utama' => [
                'required',
                'regex:/^#[0-9A-Fa-f]{6}$/',
            ],
            'logo' => [
                'nullable',
                'file',
                'mimes:png,jpg,jpeg,webp,svg',
                'max:4096',
            ],
            'favicon' => [
                'nullable',
                'file',
                'mimes:png,jpg,jpeg,webp,ico,svg',
                'max:2048',
            ],
        ]);

        $settings = Pengaturan::current();

        $settings->fill([
            'nama_aplikasi' => $validated['nama_aplikasi'],
            'nama_desa' => $validated['nama_desa'],
            'kecamatan' => $validated['kecamatan'] ?? null,
            'kabupaten' => $validated['kabupaten'] ?? null,
            'nama_kepala_desa' =>
                $validated['nama_kepala_desa'] ?? null,
            'subjudul' => $validated['subjudul'] ?? null,
            'deskripsi_desa' => $validated['deskripsi_desa'] ?? null,
            'alamat_desa' => $validated['alamat_desa'] ?? null,
            'telepon_desa' => $validated['telepon_desa'] ?? null,
            'email_desa' => $validated['email_desa'] ?? null,
            'jam_pelayanan' => $validated['jam_pelayanan'] ?? null,
            'instagram_url' => $validated['instagram_url'] ?? null,
            'facebook_url' => $validated['facebook_url'] ?? null,
            'maps_url' => $validated['maps_url'] ?? null,
            'icon_class' => $validated['icon_class'],
            'warna_utama' => $validated['warna_utama'],
        ]);

        if ($request->boolean('hapus_logo')) {
            $this->deleteStoredFile($settings->logo_path);
            $settings->logo_path = null;
        }

        if ($request->hasFile('logo')) {
            $this->deleteStoredFile($settings->logo_path);
            $settings->logo_path = $this->storeImage(
                $request->file('logo'),
                'logo'
            );
        }

        if ($request->boolean('hapus_favicon')) {
            $this->deleteStoredFile($settings->favicon_path);
            $settings->favicon_path = null;
        }

        if ($request->hasFile('favicon')) {
            $this->deleteStoredFile($settings->favicon_path);
            $settings->favicon_path = $this->storeImage(
                $request->file('favicon'),
                'favicon'
            );
        }

        $settings->save();

        return back()->with(
            'success',
            'Pengaturan tampilan berhasil disimpan.'
        );
    }

    public function storeSlide(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        BerandaSlide::create([
            'judul' => $validated['judul'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'gambar_path' => $this->storeImage(
                $request->file('gambar'),
                'slide',
                'beranda'
            ),
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'aktif' => $request->boolean('aktif'),
        ]);

        return back()->with('success', 'Foto carousel berhasil ditambahkan.');
    }

    public function updateSlide(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['nullable', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:999'],
            'aktif' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $slide = BerandaSlide::findOrFail($id);
        $slide->fill([
            'judul' => $validated['judul'] ?? null,
            'deskripsi' => $validated['deskripsi'] ?? null,
            'urutan' => (int) ($validated['urutan'] ?? 0),
            'aktif' => $request->boolean('aktif'),
        ]);

        if ($request->hasFile('gambar')) {
            $this->deleteStoredFile(
                $slide->gambar_path,
                'uploads/beranda/'
            );
            $slide->gambar_path = $this->storeImage(
                $request->file('gambar'),
                'slide',
                'beranda'
            );
        }

        $slide->save();

        return back()->with('success', 'Foto carousel berhasil diperbarui.');
    }

    public function destroySlide(int $id): RedirectResponse
    {
        $slide = BerandaSlide::findOrFail($id);

        $this->deleteStoredFile(
            $slide->gambar_path,
            'uploads/beranda/'
        );
        $slide->delete();

        return back()->with('success', 'Foto carousel berhasil dihapus.');
    }

    public function updateSecurity(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make(
                $validated['password_baru']
            ),
        ]);

        return back()->with(
            'success',
            'Password akun berhasil diperbarui.'
        );
    }

    private function storeImage(
        UploadedFile $file,
        string $prefix,
        string $directoryName = 'settings'
    ): string {
        $directory = public_path('uploads/' . $directoryName);

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );
        $filename = $prefix . '-' . Str::uuid() . '.' . $extension;

        $file->move($directory, $filename);

        return 'uploads/' . $directoryName . '/' . $filename;
    }

    private function deleteStoredFile(
        ?string $path,
        string $allowedPrefix = 'uploads/settings/'
    ): void
    {
        if (
            ! $path
            || ! str_starts_with($path, $allowedPrefix)
        ) {
            return;
        }

        $absolutePath = public_path($path);

        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }
    }
}
