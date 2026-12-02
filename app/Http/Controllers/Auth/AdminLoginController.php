<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/** Login panel admin. Terpisah dari login toko (/masuk). */
class AdminLoginController extends Controller
{
    public function show()
    {
        if (Auth::check() && Auth::user()->role === 'admin' && Auth::user()->status === 'active') {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $key = Str::lower($data['email']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."]);
        }

        // Hanya akun admin yang aktif yang boleh masuk.
        $ok = Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'admin',
            'status' => 'active',
        ], $request->boolean('remember'));

        if (! $ok) {
            RateLimiter::hit($key, 60);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah, atau akun ini bukan admin.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        // Selalu berakhir di panel admin, tidak pernah di halaman toko
        $to = $request->session()->pull('url.intended');
        if (! $to || ! str_contains($to, '/admin') || str_contains($to, '/admin/login')) {
            $to = route('admin.dashboard');
        }

        return redirect($to);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
