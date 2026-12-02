<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class CustomerController extends Controller
{
    public function index(Request $r)
    {
        $q = User::where('role', 'customer')->withCount('orders')->latest();
        if ($k = $r->q) $q->where(fn ($w) => $w->where('username', 'like', "%$k%")->orWhere('email', 'like', "%$k%")->orWhere('num_phone', 'like', "%$k%"));
        if ($r->status) $q->where('status', $r->status);

        return view('admin.customers.index', [
            'users' => $q->paginate(8)->withQueryString(),
            'counts' => User::where('role', 'customer')->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'customer', 404);
        $user->load(['addresses', 'orders' => fn ($o) => $o->latest()->take(10)]);

        return view('admin.customers.show', ['user' => $user]);
    }

    // public function updateStatus(Request $r, User $user)
    // {
    //     abort_unless($user->role === 'customer', 404);
    //     $data = $r->validate(['status' => ['required', 'in:active,suspended,disabled']]);
    //     $user->update($data);

    //     return back()->with('ok', 'Status pelanggan diperbarui.');
    // }


    // Menangguhkan akun pelanggan
    public function suspend(User $user)
    {
        abort_unless($user->role === 'customer', 404);

        abort_unless($user->status === 'active', 403);

        $user->update([
            'status' => 'suspended'
        ]);

        return back()->with('ok', 'Akun pelanggan berhasil ditangguhkan.');
    }

    // Mengaktifkan kembali akun pelanggan
    public function activate(User $user)
    {
        abort_unless($user->role === 'customer', 404);

        abort_unless(
            in_array($user->status, ['suspended', 'disabled']),
            403
        );

        $user->update([
            'status' => 'active'
        ]);

        return back()->with('ok', 'Akun pelanggan berhasil diaktifkan kembali.');
    }

}
