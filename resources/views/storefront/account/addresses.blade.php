@extends('layouts.store')

@section('title', 'Alamat Saya — Kait & Khad')

@section('content')
<div class="wrap page page-narrow">
    <div class="page-head"><h1>Alamat saya</h1><p>Alamat tersimpan dipakai otomatis saat checkout.</p></div>
    @include('storefront.partials.account-nav', ['active' => 'addresses'])

    @forelse ($addresses as $a)
        <article class="panel addr-card">
            <div class="addr-top">
                <span class="addr-label">{{ $a->label ?: 'Alamat' }}</span>
                @if ($a->is_default)<span class="badge badge-inline">Alamat utama</span>@endif
            </div>
            <p class="address">
                <strong>{{ $a->recipient_name }}</strong> · {{ $a->num_phone }}<br>
                {{ $a->address_line }}<br>
                {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}
            </p>
            <div class="addr-actions">
                <a class="text-link" href="{{ route('addresses.edit', $a->id) }}">Ubah</a>
                @unless ($a->is_default)
                    <form method="POST" action="{{ route('addresses.default', $a->id) }}">@csrf @method('PATCH')<button type="submit" class="link-btn link-btn-plain">Jadikan alamat utama</button></form>
                @endunless
                <form method="POST" action="{{ route('addresses.destroy', $a->id) }}" onsubmit="return confirm('Hapus alamat ini?')">@csrf @method('DELETE')<button type="submit" class="link-btn">Hapus</button></form>
            </div>
        </article>
    @empty
        <div class="empty-box">
            <h2>Belum ada alamat</h2>
            <p>Tambahkan alamat pengiriman supaya checkout lebih cepat.</p>
        </div>
    @endforelse

    <a href="{{ route('addresses.create') }}" class="btn btn-block" style="margin-top:8px">+ Tambah alamat baru</a>
</div>
@endsection
