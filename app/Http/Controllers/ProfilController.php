<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(): View
    {
        $user = Auth::user();

        return view('profile.edit', [
            'user' => $user,
            'layout' => $user->role === 'admin'
                ? 'layouts.admin'
                : 'layouts.dashboard',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama_lengkap' => [
                'required',
                'string',
                'max:150',
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tb_users', 'username')
                    ->ignore($user->id_user, 'id_user'),
            ],
            'foto' => [
                'nullable',
                'file',
                'mimes:png,jpg,jpeg,webp',
                'max:4096',
            ],
            'password_baru' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user->fill([
            'nama_lengkap' => $validated['nama_lengkap'],
            'username' => $validated['username'],
        ]);

        if ($request->boolean('hapus_foto')) {
            $this->deleteStoredFile($user->foto_path);
            $user->foto_path = null;
        }

        if ($request->hasFile('foto')) {
            $this->deleteStoredFile($user->foto_path);
            $user->foto_path = $this->storePhoto(
                $request->file('foto')
            );
        }

        if (! empty($validated['password_baru'])) {
            $user->password = Hash::make(
                $validated['password_baru']
            );
        }

        $user->save();

        if ($user->pengurus && $user->role !== 'admin') {
            $user->pengurus->update([
                'nama_ketua' => $validated['nama_lengkap'],
            ]);
        }

        return back()->with(
            'success',
            'Profil, foto, dan keamanan akun berhasil diperbarui.'
        );
    }

    private function storePhoto(UploadedFile $file): string
    {
        $directory = public_path('uploads/users');

        if (! is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = strtolower(
            $file->getClientOriginalExtension()
        );
        $filename = 'user-' . Str::uuid() . '.' . $extension;

        $file->move($directory, $filename);

        return 'uploads/users/' . $filename;
    }

    private function deleteStoredFile(?string $path): void
    {
        if (
            ! $path
            || ! str_starts_with($path, 'uploads/users/')
        ) {
            return;
        }

        $absolutePath = public_path($path);

        if (is_file($absolutePath)) {
            unlink($absolutePath);
        }
    }
}
