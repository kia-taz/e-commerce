@extends('layouts.app')
@section('title', 'Detail Pelanggan')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>{{ $user->username }}</h1><p class="sub2">{{ $user->email }} &middot; <x-badge type="user" :value="$user->status"/></p></div>
    <a class="btn o" href="{{ route('admin.customers.index') }}" style="text-decoration:none">Kembali</a></div>
<div class="cols"><div>
    <div class="c"><div class="ch"><h3>Pesanan Terbaru</h3></div>
        <div class="tw"><table>
            <tr><th>No. Pesanan</th><th>Tanggal</th><th>Total</th><th>Status</th><th></th></tr>
            @forelse ($user->orders as $o)
                <tr><td>#{{ $o->order_number }}</td><td>{{ $o->created_at->format('d M Y') }}</td><td>{{ \App\Support\Fmt::rp($o->grand_total) }}</td><td><x-badge type="order" :value="$o->status"/></td><td><a class="lk" href="{{ route('admin.orders.show', $o) }}">Detail</a></td></tr>
            @empty<tr><td colspan="5">Belum ada pesanan.</td></tr>@endforelse
        </table></div>
    </div>
    <div class="c"><div class="ch"><h3>Alamat</h3></div>
        @forelse ($user->addresses as $a)
            <div class="li"><div><b>{{ $a->label ?: 'Alamat' }}</b>@if ($a->is_default) <span class="t ok">Utama</span>@endif<br><span style="color:#5a6682;font-size:12px">{{ $a->recipient_name }} &middot; {{ $a->num_phone }}<br>{{ $a->address_line }}, {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}</span></div></div>
        @empty<p class="sub2">Belum ada alamat.</p>@endforelse
    </div>
</div>
<div>
    <div class="c">
        <div class="ch">
            <h3>Status Akun</h3>
        </div>

        <p style="margin-bottom: 15px">
            <x-badge type="user" :value="$user->status"/>
        </p>

        @if ($user->status === 'active')

            <p class="sub2">
                Pelanggan dapat menggunakan toko dan melakukan pemesanan seperti biasa.
            </p>

            <form method="POST"
                action="{{ route('admin.customers.suspend', $user) }}"
                onsubmit="return confirm('Yakin ingin menangguhkan akun pelanggan ini?')">
                @csrf

                <button type="submit" class="btn">
                    Tangguhkan Akun
                </button>
            </form>

        @elseif ($user->status === 'suspended')

            <p class="sub2">
                Akun sedang ditangguhkan. Pelanggan tidak dapat membuat pesanan baru.
            </p>

            <form method="POST"
                action="{{ route('admin.customers.activate', $user) }}"
                onsubmit="return confirm('Aktifkan kembali akun pelanggan ini?')">
                @csrf

                <button type="submit" class="btn">
                    Aktifkan Kembali
                </button>
            </form>

        @elseif ($user->status === 'disabled')

            <p class="sub2">
                Akun dinonaktifkan oleh pelanggan. Akun tetap tersimpan dan dapat dipulihkan.
            </p>

            <form method="POST"
                action="{{ route('admin.customers.activate', $user) }}"
                onsubmit="return confirm('Aktifkan kembali akun pelanggan ini?')">
                @csrf

                <button type="submit" class="btn">
                    Aktifkan Kembali
                </button>
            </form>

        @endif
    </div>

    <div class="c"><div class="ch"><h3>Kontak</h3></div><p style="margin:0;font-size:13px;line-height:1.7">Telepon: {{ $user->num_phone ?: '-' }}<br>Terdaftar: {{ $user->created_at?->format('d M Y') }}</p></div>
</div></div>
</div>
@endsection
     