<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller untuk mengelola proses autentikasi (Login, Register, Logout).
 */
class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir Login.
     *
     * @return View|RedirectResponse Halaman login atau redirect jika sudah masuk.
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('home');
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna dan mengarahkan berdasarkan peran (role).
     *
     * @param  LoginRequest  $request  Request login yang sudah tervalidasi.
     * @return RedirectResponse Redirect ke dashboard admin atau halaman utama user.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Email atau kata sandi yang Anda masukkan salah.'])
                ->with('error', 'Login gagal. Periksa kembali email dan kata sandi Anda.');
        }

        $request->session()->regenerate();

        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()
                ->intended(route('admin.dashboard'))
                ->with('success', "Selamat datang kembali, {$user->name}!");
        }

        return redirect()
            ->intended(route('services.index'))
            ->with('success', "Halo, {$user->name}! Selamat datang di GymBook.");
    }

    /**
     * Menampilkan halaman formulir Registrasi Member baru.
     *
     * @return View|RedirectResponse Halaman register atau redirect jika sudah masuk.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Menyimpan akun Member baru dan langsung melakukan login otomatis.
     *
     * @param  RegisterRequest  $request  Request registrasi yang sudah tervalidasi.
     * @return RedirectResponse Redirect ke halaman katalog layanan.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => $validated['password'],
            'role' => User::ROLE_USER,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('services.index')
            ->with('success', 'Registrasi berhasil! Akun Member Anda sudah aktif.');
    }

    /**
     * Mengakhiri sesi pengguna yang sedang login.
     *
     * @param  Request  $request  Request HTTP saat ini.
     * @return RedirectResponse Redirect ke halaman Home.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda telah berhasil keluar dari akun.');
    }
}
