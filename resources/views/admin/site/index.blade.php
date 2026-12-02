@extends('layouts.app')
@section('title', 'Edit Toko')
@section('par', 'Edit Toko')
@section('sub', '')

@section('content')
@include('admin.partials.kp-style')
@php
    $v = fn ($key) => old('site.'.$key, $stored['site_'.$key] ?? '');
    $on = fn ($key) => old('toggle.'.$key, $stored['site_'.$key] ?? \App\Support\Site::DEFAULTS[$key] ?? '1') === '1';
    $help = 'font-size:12px;color:#64748b';
@endphp
<div class="kp" data-page="site">
@include('admin.partials.flash')

<form method="post" action="{{ route('admin.site.update') }}" enctype="multipart/form-data">
@csrf @method('PUT')
<div class="hd">
    <div><h1>Edit Toko</h1><p class="sub2">Ubah logo, foto, dan teks tampilan toko. Kolom yang dikosongkan memakai teks bawaan (terlihat sebagai tulisan abu-abu).</p></div>
    <button type="submit" class="btn">Simpan Perubahan</button>
</div>

<datalist id="link-list">@foreach ($links as $l)<option value="{{ $l }}">@endforeach</datalist>

<div class="cols">
<div>
    {{-- LOGO & TEMA --}}
    <div class="c">
        <div class="ch"><h3>Logo toko</h3></div>

        <label>Logo toko</label>
        <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap">
            @if ($logo = \App\Support\Site::logoUrl())
                <img src="{{ $logo }}" alt="Logo" style="height:48px;max-width:160px;object-fit:contain;border:1px solid #e2e8f0;border-radius:10px;padding:4px;background:#fff">
            @else
                <span style="{{ $help }}">Belum ada logo. Memakai ikon bawaan.</span>
            @endif
            <div>
                <input type="file" name="logo" accept="image/*" style="margin:0">
                @if ($logo)<label style="font-weight:400;display:block;margin-top:6px"><input type="checkbox" name="remove_logo" value="1" style="width:auto;margin:0 6px 0 0">Hapus logo (kembali ke ikon bawaan)</label>@endif
            </div>
        </div>
        <small style="{{ $help }}">Disarankan PNG/WEBP dengan latar transparan. Maksimal 4 MB.</small>
        @error('logo')<p style="color:#c62828;margin:4px 0 0">{{ $message }}</p>@enderror
    </div>

    @foreach ($sections as $sKey => $section)
        <div class="c">
            <div class="ch"><h3>{{ $section['title'] }}</h3></div>

            @foreach ($section['toggles'] as $tKey => $tLabel)
                <label style="display:block;font-weight:400;margin:0 0 8px">
                    <input type="hidden" name="toggle[{{ $tKey }}]" value="0">
                    <input type="checkbox" name="toggle[{{ $tKey }}]" value="1" @checked($on($tKey)) style="width:auto;margin:0 8px 0 0">{{ $tLabel }}
                </label>
            @endforeach

            @if ($sKey === 'hero')
                <label>Foto hero (foto besar di beranda)</label>
                <div style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin-bottom:6px">
                    <img src="{{ \App\Support\Site::heroUrl() }}" alt="Foto hero" style="width:120px;height:90px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0">
                    <div>
                        <input type="file" name="hero_image" accept="image/*" style="margin:0">
                        @if (\App\Support\Site::imageUrl('hero_image'))<label style="font-weight:400;display:block;margin-top:6px"><input type="checkbox" name="remove_hero_image" value="1" style="width:auto;margin:0 6px 0 0">Hapus (kembali ke foto bawaan)</label>@endif
                    </div>
                </div>
                <small style="{{ $help }}">Disarankan foto landscape, minimal 1200 px lebar. Maksimal 4 MB.</small>
                @error('hero_image')<p style="color:#c62828;margin:4px 0 0">{{ $message }}</p>@enderror
            @endif

            @foreach ($section['fields'] as $key => [$label, $type, $max])
                <label for="f_{{ $key }}">{{ $label }}</label>
                @if ($type === 'area')
                    <textarea id="f_{{ $key }}" name="site[{{ $key }}]" rows="3" maxlength="{{ $max }}" placeholder="{{ \App\Support\Site::defaultFor($key) }}">{{ $v($key) }}</textarea>
                @else
                    <input id="f_{{ $key }}" name="site[{{ $key }}]" value="{{ $v($key) }}" maxlength="{{ $max }}" placeholder="{{ \App\Support\Site::defaultFor($key) }}" @if ($type === 'url') list="link-list" @endif>
                @endif
                @error('site.'.$key)<p style="color:#c62828;margin:4px 0 0">{{ $message }}</p>@enderror
            @endforeach
        </div>
    @endforeach
</div>

<div>
    <div class="c tip">
        <h3>Cara kerja</h3>
        <p>Ini seperti templat: struktur toko tetap, tapi logo, foto, dan teks bisa kamu ganti jadi apa pun, termasuk untuk jenis toko lain.</p>
        <p>Tautan boleh diawali <b>/</b> (halaman toko, contoh <b>/produk</b>) atau <b>https://</b>. Pilih dari saran yang muncul saat mengetik.</p>
        <p>Yang tidak bisa diubah dari sini: menu atas, halaman produk, keranjang, dan checkout.</p>
    </div>
    <div class="c">
        <div class="ch"><h3>Lihat hasilnya</h3></div>
        <a class="btn" href="{{ route('store.home') }}" target="_blank" rel="noopener">Buka toko &rarr;</a>
    </div>
</div>
</div>
</form>

<form method="post" action="{{ route('admin.site.reset') }}" onsubmit="return confirm('Kembalikan SEMUA teks, foto, dan logo ke bawaan?')" style="margin-top:14px">
    @csrf
    <button type="submit" class="btn" style="background:#fdecea;color:#c62828">Kembalikan semua ke bawaan</button>
</form>
</div>
@endsection
