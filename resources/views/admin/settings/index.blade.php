@extends('layouts.app')
@section('title', 'Pengaturan')
@section('par', 'Pengaturan')
@section('sub', '')

@section('content')
@include('admin.partials.kp-style')
@php
    $val = fn ($key, $default = null) => old($key, \App\Support\StoreSettings::get($key, $default));
    $zoneRows = old('zone_province') !== null
        ? collect(old('zone_province'))->map(fn ($p, $i) => ['province' => $p, 'cost' => old('zone_cost')[$i] ?? ''])->all()
        : $zones;
    $payOn = old('payment_methods', $activePayments ?? collect($groups)->flatMap(fn ($g) => array_keys($g['methods']))->all());
    $svcOn = old('shipping_services', $activeServices);
    $ntfOn = session()->hasOldInput() ? array_keys(array_filter($notify, fn ($l, $k) => old($k), ARRAY_FILTER_USE_BOTH)) : $notifyOn;
@endphp
<div class="kp" data-page="settings">
@include('admin.partials.flash')
<form method="post" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
<div class="hd">
    <div><h1>Pengaturan</h1><p class="sub2">Atur informasi dan preferensi toko kamu. Perubahan langsung dipakai di toko.</p></div>
    <button type="submit" class="btn">Simpan Perubahan</button>
</div>

<div class="cols">
<div>
    <div class="c">
        <div class="ch"><h3>Informasi Toko</h3></div>
        <label for="store_name">Nama Toko</label>
        <input id="store_name" name="store_name" value="{{ $val('store_name', config('shop.name')) }}" required>
        <label for="store_email">Email Toko</label>
        <input id="store_email" name="store_email" type="email" value="{{ $val('store_email') }}">
        <label for="store_whatsapp">WhatsApp Toko (tombol Chat di toko)</label>
        <input id="store_whatsapp" name="store_whatsapp" value="{{ $val('store_whatsapp', config('shop.whatsapp')) }}" placeholder="081234567890">
        <small style="color:#64748b">Angka saja. Boleh diawali 0 atau 62.</small>
        <label for="store_phone">Telepon</label>
        <input id="store_phone" name="store_phone" value="{{ $val('store_phone') }}">
        <label for="store_address">Alamat Toko</label>
        <textarea id="store_address" name="store_address" rows="3">{{ $val('store_address') }}</textarea>
    </div>

    <div class="c">
        <div class="ch"><h3>Pengiriman</h3></div>
        <label for="shipping_flat">Ongkos kirim standar (Rp)</label>
        <input id="shipping_flat" name="shipping_flat" type="number" min="0" value="{{ $val('shipping_flat', config('shop.shipping_flat')) }}" required>
        <small style="color:#64748b">Dipakai untuk semua provinsi yang tidak ada di daftar tarif di bawah.</small>

        <label>Tarif khusus per provinsi tujuan <span style="font-weight:400;color:#64748b">(boleh dikosongkan)</span></label>
        <div id="zones">
            @foreach (array_pad($zoneRows, count($zoneRows) + 1, ['province' => '', 'cost' => '']) as $z)
                <div class="zrow" style="display:flex;gap:8px;margin-bottom:8px">
                    <input name="zone_province[]" value="{{ $z['province'] }}" placeholder="Provinsi, mis. Kalimantan Timur">
                    <input name="zone_cost[]" type="number" min="0" value="{{ $z['cost'] }}" placeholder="Ongkir (Rp)" style="max-width:150px">
                </div>
            @endforeach
        </div>
        <button type="button" class="btn" style="background:#eef2f7;color:#334155" id="add-zone">+ Tambah provinsi</button>
        <small style="display:block;color:#64748b;margin-top:6px">Contoh: Kalimantan Timur = 20000, Jawa Barat = 15000. Pelanggan melihat ongkir sesuai alamat yang dipilih.</small>

        <label for="shipping_extra_per_kg">Tambahan per kg berikutnya (Rp)</label>
        <input id="shipping_extra_per_kg" name="shipping_extra_per_kg" type="number" min="0" value="{{ $val('shipping_extra_per_kg', 0) }}">
        <small style="color:#64748b">Isi 0 kalau ongkir tidak bergantung berat. Berat dihitung dari berat tiap produk.</small>

        <label for="free_shipping_min">Gratis ongkir untuk belanja minimal (Rp)</label>
        <input id="free_shipping_min" name="free_shipping_min" type="number" min="0" value="{{ $val('free_shipping_min', config('shop.free_shipping_min')) }}">
        <small style="color:#64748b">Isi 0 kalau tidak ada gratis ongkir.</small>

        <label for="origin_city">Kota Asal Pengiriman</label>
        <input id="origin_city" name="origin_city" value="{{ $val('origin_city') }}">

        <label>Layanan Pengiriman Aktif</label>
        @foreach ($services as $svc)
            <label style="display:block;font-weight:400"><input type="checkbox" name="shipping_services[]" value="{{ $svc }}" @checked(in_array($svc, $svcOn, true)) style="width:auto;margin:0 8px 0 0">{{ $svc }}</label>
        @endforeach
    </div>

    <div class="c">
        <div class="ch"><h3>Pembayaran</h3></div>
        <p class="sub2" style="margin:0 0 10px">Pilih metode yang tampil di checkout toko. Semua bank Virtual Account bisa diaktifkan bersamaan.</p>
        @foreach ($groups as $group)
            <label>{{ $group['label'] }}</label>
            @foreach ($group['methods'] as $key => $label)
                <label style="display:inline-block;font-weight:400;margin-right:16px"><input type="checkbox" name="payment_methods[]" value="{{ $key }}" @checked(in_array($key, $payOn, true)) style="width:auto;margin:0 8px 0 0">{{ $label }}</label>
            @endforeach
        @endforeach
        <p class="sub2" style="margin:12px 0 0">Mode pembayaran saat ini: <b>{{ $driver === 'sandbox' ? 'Simulasi (uji coba, bukan uang sungguhan)' : $driver }}</b></p>
    </div>
</div>

<div>
    <div class="c">
        <div class="ch"><h3>Notifikasi</h3></div>
        @foreach ($notify as $key => $label)
            <label style="display:block;font-weight:400"><input type="checkbox" name="{{ $key }}" value="1" @checked(in_array($key, $ntfOn, true)) style="width:auto;margin:0 8px 0 0">{{ $label }}</label>
        @endforeach
    </div>
    <div class="c">
        <div class="ch"><h3>Tampilan toko</h3></div>
        <p class="sub2" style="margin:0 0 10px">Ubah logo, foto, dan teks beranda.</p>
        <a class="btn" href="{{ route('admin.site.index') }}">Edit Toko &rarr;</a>
    </div>
    <div class="c">
        <div class="ch"><h3>Refund</h3></div>
        @php($pendingRefunds = \Illuminate\Support\Facades\Schema::hasTable('refunds') ? \App\Models\Refund::where('status', 'requested')->count() : 0)
        <p class="sub2" style="margin:0 0 10px">{{ $pendingRefunds > 0 ? $pendingRefunds.' permintaan refund menunggu diproses.' : 'Proses permintaan refund pelanggan.' }}</p>
        <a class="btn" href="{{ route('admin.refunds.index') }}">Buka Refund &rarr;</a>
    </div>
    <div class="c tip"><h3>Tips</h3><p>Nama toko, WhatsApp, ongkir, dan metode pembayaran langsung dipakai di toko setelah kamu menekan Simpan Perubahan.</p></div>
</div>
</div>
</form>
</div>
<script>
document.getElementById('add-zone')?.addEventListener('click', function () {
    var row = document.querySelector('#zones .zrow').cloneNode(true);
    row.querySelectorAll('input').forEach(function (i) { i.value = ''; });
    document.getElementById('zones').appendChild(row);
});
</script>
@endsection
