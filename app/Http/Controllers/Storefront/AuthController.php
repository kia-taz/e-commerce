<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        $this->rememberPreviousPage();

        return view('storefront.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        // Akun admin tidak dipakai di toko: admin punya halaman login sendiri
        $existing = User::where('email', trim($data['email']))->first();
        if ($existing && $existing->role === 'admin' && Hash::check($data['password'], $existing->password)) {
            throw ValidationException::withMessages([
                'email' => 'Ini akun admin. Masuk ke panel admin lewat halaman admin (/admin/login). Untuk belanja, pakai akun pelanggan.',
            ]);
        }

        $ok = Auth::attempt([
            'email' => trim($data['email']),
            'password' => $data['password'],
            'role' => 'customer',
            'status' => 'active',
        ], $request->boolean('remember'));

        if (! $ok) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi salah, atau akunmu sedang tidak aktif.',
            ]);
        }

        $request->session()->regenerate();

        return redirect($this->storeDestination());
    }

    public function showRegister(): View
    {
        $this->rememberPreviousPage();

        return view('storefront.auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email ini sudah terdaftar. Coba masuk saja ya.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Ulangi kata sandi belum sama.',
        ]);

        $user = new User();
        $user->forceFill([
            'username' => $data['username'],
            'email' => trim($data['email']),
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'status' => 'active',
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->storeDestination())
            ->with('status', 'Akunmu sudah dibuat. Selamat datang, '.$user->username.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('store.home')->with('status', 'Kamu sudah keluar. Sampai jumpa!');
    }

    /** Setelah masuk/daftar, kembali ke halaman toko yang tadi dituju (hanya halaman di situs ini, bukan admin). */
    private function storeDestination(): string
    {
        $to = session()->pull('store.intended');
        $home = route('store.home');

        if (! $to || ! str_starts_with($to, url('/')) || str_contains($to, '/admin')) {
            return $home;
        }

        return $to;
    }

    /** Ingat halaman toko sebelumnya, supaya setelah masuk pelanggan kembali ke sana. */
    private function rememberPreviousPage(): void
    {
        $prev = url()->previous();
        if (! session()->has('store.intended')
            && str_starts_with($prev, url('/'))
            && ! str_contains($prev, '/masuk') && ! str_contains($prev, '/daftar') && ! str_contains($prev, '/admin')) {
            session(['store.intended' => $prev]);
        }
    }
}
