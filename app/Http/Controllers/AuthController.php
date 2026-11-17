<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login rahasia admin
     */
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login administrator dengan proteksi brute-force
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('email')) . '|' . $request->ip());

        // Proteksi brute-force rate limiting (maksimal 5 percobaan per menit)
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $user = Auth::user();

            // Verifikasi hak akses administrator
            if (!$user->isAdmin()) {
                Auth::logout();
                RateLimiter::hit($throttleKey, 60);

                throw ValidationException::withMessages([
                    'email' => 'Kredensial yang Anda masukkan tidak valid.',
                ]);
            }

            // Bersihkan counter rate limiter setelah login berhasil
            RateLimiter::clear($throttleKey);

            // Regenerasi session ID untuk mencegah session fixation attacks
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang kembali, Administrator!');
        }

        // Catat kegagalan login untuk rate limiting
        RateLimiter::hit($throttleKey, 60);

        // Pesan error generik untuk mencegah user enumeration
        throw ValidationException::withMessages([
            'email' => 'Kredensial yang Anda masukkan tidak valid.',
        ]);
    }

    /**
     * Proses logout dan invalidasi session
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate session data
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil logout.');
    }
}
