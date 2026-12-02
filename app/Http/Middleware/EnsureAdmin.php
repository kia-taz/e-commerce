<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // Belum masuk: ke halaman masuk, lalu kembali ke halaman admin yang dituju.
        if (! $user) {
            return redirect()->guest(url('/masuk'))->with('status', 'Masuk dengan akun admin untuk membuka panel admin.');
        }

        // Pelanggan yang sedang masuk dikembalikan ke toko, tanpa dikeluarkan.
        if ($user->role !== 'admin') {
            return redirect()->route('store.home')->with('status', 'Halaman itu khusus admin.');
        }

        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/masuk');
        }

        return $next($request);
    }
}
