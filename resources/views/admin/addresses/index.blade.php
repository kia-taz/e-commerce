@extends('layouts.app')
@section('title', 'Alamat')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Alamat</h1><p class="sub2">Daftar alamat pengiriman milik pelanggan.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="pin" label="Total Alamat" :value="$total"/>
        <x-stat icon="user" label="Alamat Utama" :value="$default"/>
        <x-stat icon="truck" label="Kota Terjangkau" :value="$cities"/>
        <x-stat icon="file" label="Belum Lengkap" :value="$incomplete"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari penerima, kota, atau kode pos...', 'selects' => [
            'province' => ['label' => 'Semua Provinsi', 'options' => $provinces->keys()->combine($provinces->keys())],
            'city' => ['label' => 'Semua Kota', 'options' => $cityList->combine($cityList)],
        ]])
        <div class="tw"><table>
            <tr><th>Pelanggan</th><th>Label</th><th>Penerima</th><th>Telepon</th><th>Kota</th><th>Provinsi</th><th>Kode Pos</th><th>Utama</th></tr>
            @forelse ($addresses as $a)
                <tr><td>@if ($a->user)<a class="lk" href="{{ route('admin.customers.show', $a->user) }}">{{ $a->user->username }}</a>@else - @endif</td><td>{{ $a->label ?: '-' }}</td><td>{{ $a->recipient_name }}</td><td>{{ $a->num_phone }}</td>
                    <td>{{ $a->city }}</td><td>{{ $a->province }}</td><td>{{ $a->postal_code ?: '-' }}</td><td><span class="t {{ $a->is_default ? 'ok' : 'gy' }}">{{ $a->is_default ? 'Ya' : 'Tidak' }}</span></td></tr>
            @empty<tr><td colspan="8">Belum ada alamat. Alamat dibuat pelanggan saat checkout.</td></tr>@endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $addresses])
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Provinsi Teratas</h3></div>
        @forelse ($provinces->take(5) as $name => $n)<div class="li"><x-icon name="pin" color="#3a4660"/>{{ $name }}<em>{{ $n }}</em></div>@empty<p class="sub2">Belum ada data.</p>@endforelse
    </div>
@include('admin.partials.tip', ['text' => 'Alamat yang dipilih saat checkout disalin ke pesanan, jadi mengubah alamat tidak mengubah pesanan lama.'])
</div></div>
</div>
@endsection
