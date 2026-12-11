<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user()->role);
        }

        $title = "Login | SIDKES";
        return view('login', compact('title'));
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if (
                in_array($user->role, ['rt', 'rw'], true)
                && $user->pengurus
                && $user->pengurus->status !== 'Aktif'
            ) {
                Auth::logout();

                return back()
                    ->with('error', 'Akun Ketua RT/RW sedang nonaktif. Hubungi admin desa.')
                    ->withInput();
            }

            $request->session()->regenerate();

            return $this->redirectBasedOnRole($user->role);
        }

        return back()->with('error', 'Username atau Password salah!')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    private function redirectBasedOnRole($role)
    {
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'rt') {
            return redirect()->route('dashboard.rt');
        }

        if ($role === 'rw') {
            return redirect()->route('dashboard.rw');
        }

        return redirect('/');
    }
}
