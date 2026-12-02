<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/** Halaman pelanggan yang butuh login. Tamu diarahkan ke halaman masuk toko (bukan login admin). */
class CustomerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            // Kunci khusus toko, supaya tidak tercampur dengan tujuan login admin
            session(['store.intended' => $request->isMethod('GET') ? $request->fullUrl() : url()->previous()]);

            return redirect()->route('customer.login')
                ->with('status', 'Masuk dulu ya untuk melanjutkan belanja.');
        }

        return $next($request);
    }
}
