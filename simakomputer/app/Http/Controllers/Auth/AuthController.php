<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller autentikasi satu pintu (Login, Register Pelanggan, dan Logout) untuk Admin & Pelanggan.
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir masuk (/login) beserta tombol isi cepat akun demo.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses autentikasi email & password, meregenerasi ID sesi untuk keamanan,
     * lalu mengarahkan Admin ke Dashboard Admin dan Pelanggan langsung ke beranda toko.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau password yang Anda masukkan salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'home');
    }

    /**
     * Menampilkan halaman formulir pendaftaran akun pelanggan baru (/register).
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Memvalidasi pendaftaran, membuat akun baru dengan peran selalu dikunci ke "pelanggan",
     * langsung masuk (auto-login), dan mengarahkan ke beranda toko.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_PELANGGAN,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    /**
     * Mengakhiri sesi login pengguna saat ini, membersihkan data sesi & token CSRF,
     * lalu mengarahkan kembali ke halaman /login dengan notifikasi toast.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Anda telah berhasil keluar.');
    }
}
