<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        return view('storefront.account.index', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'num_phone' => ['nullable', 'regex:/^[0-9]{9,12}$/'],
        ], [
            'username.required' => 'Nama wajib diisi.',
            'num_phone.regex' => 'Nomor HP berisi 9–12 angka, tanpa spasi atau tanda hubung.',
        ]);

        $request->user()->forceFill([
            'username' => $data['username'],
            'num_phone' => $data['num_phone'] ?? null,
        ])->save();

        return back()->with('status', 'Profilmu sudah diperbarui.');
    }
}
