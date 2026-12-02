@extends('layouts.store')

@section('title', ($address ? 'Ubah alamat' : 'Tambah alamat').' — Kait & Khad')

@section('content')
@php
    $v = fn ($key, $default = null) => old($key, $address?->{$key} ?? $default);
@endphp
<div class="wrap page page-narrow">
    @if ($next === 'checkout')
        @include('storefront.partials.steps', ['current' => 2])
    @endif
    <div class="page-head">
        <h1>{{ $address ? 'Ubah alamat' : ($isFirst ? 'Alamat pengiriman' : 'Tambah alamat baru') }}</h1>
        @if ($isFirst)<p>Cukup diisi sekali. Alamat ini tersimpan untuk belanja berikutnya.</p>@endif
    </div>

    <form method="POST" action="{{ $address ? route('addresses.update', $address->id) : route('addresses.store') }}" class="panel form" novalidate>
        @csrf
        @if ($address) @method('PUT') @endif
        @if ($next)<input type="hidden" name="next" value="{{ $next }}">@endif

        <div class="form-row">
            <div class="field">
                <label for="label">Simpan sebagai</label>
                <select id="label" name="label" class="@error('label') has-error @enderror">
                    @foreach ($labels as $l)
                        <option value="{{ $l }}" @selected($v('label', 'Rumah') === $l)>{{ $l }}</option>
                    @endforeach
                </select>
                @error('label')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="recipient_name">Nama penerima</label>
                <input id="recipient_name" name="recipient_name" value="{{ $v('recipient_name', $user->username) }}" autocomplete="name" required class="@error('recipient_name') has-error @enderror">
                @error('recipient_name')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="field">
            <label for="num_phone">Nomor WhatsApp</label>
            <input id="num_phone" name="num_phone" value="{{ $v('num_phone', $user->num_phone) }}" inputmode="tel" autocomplete="tel" placeholder="081234567890" required class="@error('num_phone') has-error @enderror">
            @error('num_phone')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="form-row">
            <div class="field">
                <label for="province">Provinsi</label>
                <input id="province" name="province" value="{{ $v('province') }}" autocomplete="address-level1" required class="@error('province') has-error @enderror">
                @error('province')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="city">Kota / kabupaten</label>
                <input id="city" name="city" value="{{ $v('city') }}" autocomplete="address-level2" required class="@error('city') has-error @enderror">
                @error('city')<p class="error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="form-row">
            <div class="field">
                <label for="district">Kecamatan</label>
                <input id="district" name="district" value="{{ $v('district') }}" required class="@error('district') has-error @enderror">
                @error('district')<p class="error">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="postal_code">Kode pos <span class="opt">(boleh dikosongkan)</span></label>
                <input id="postal_code" name="postal_code" value="{{ $v('postal_code') }}" inputmode="numeric" autocomplete="postal-code" maxlength="10">
            </div>
        </div>
        <div class="field">
            <label for="address_line">Alamat lengkap</label>
            <textarea id="address_line" name="address_line" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, patokan" required class="@error('address_line') has-error @enderror">{{ $v('address_line') }}</textarea>
            @error('address_line')<p class="error">{{ $message }}</p>@enderror
        </div>

        @if (! $isFirst)
            <label class="check"><input type="checkbox" name="is_default" value="1" @checked($v('is_default', false))> Jadikan alamat utama</label>
        @endif

        <div class="btn-row">
            <button type="submit" class="btn">{{ $next === 'checkout' ? 'Simpan & lanjut checkout' : 'Simpan alamat' }}</button>
            <a href="{{ $next === 'checkout' ? route('cart.index') : route('addresses.index') }}" class="btn btn-soft">Batal</a>
        </div>
    </form>
</div>
@endsection
