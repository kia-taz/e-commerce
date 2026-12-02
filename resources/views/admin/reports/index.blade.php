@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
@php
    $max = max(1, $chart->max('value'));
    $n = max(1, $chart->count());
    $slot = 420 / $n; $bw = max(6, min(34, $slot - 8));
@endphp
<div class="hd"><div><h1>Laporan</h1><p class="sub2">Ringkasan penjualan toko kamu.</p></div>
    <form method="get" style="display:flex;gap:8px;align-items:center">
        <select name="range" onchange="this.form.submit()" aria-label="Rentang waktu" style="width:auto;margin:0;height:40px">@foreach ($ranges as $k => $l)<option value="{{ $k }}" @selected($key === (string) $k)>{{ $l }}</option>@endforeach</select>
        <a class="btn" href="{{ route('admin.reports.export', ['range' => $key]) }}" style="text-decoration:none">Unduh Laporan</a>
    </form></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="card" label="Total Penjualan" :value="\App\Support\Fmt::rpShort($revenue)"/>
        <x-stat icon="cart" label="Jumlah Pesanan" :value="$orderCount"/>
        <x-stat icon="box" label="Rata-rata Pesanan" :value="\App\Support\Fmt::rpShort($average)"/>
        <x-stat icon="user" label="Pelanggan Baru" :value="$newCustomers"/>
    </div>
    <div class="c"><div class="ch"><h3>Penjualan per Hari</h3></div>
        <svg viewBox="0 0 440 180" width="100%" role="img" aria-label="Penjualan per hari">
            @foreach ($chart as $i => $c)
                @php $h = round($c['value'] / $max * 120); $x = 10 + $i * $slot + ($slot - $bw) / 2; @endphp
                <rect x="{{ round($x, 1) }}" y="{{ 140 - $h }}" width="{{ round($bw, 1) }}" height="{{ $h }}" rx="3" fill="#2f6fed"><title>{{ $c['label'] }}: {{ \App\Support\Fmt::rp($c['value']) }}</title></rect>
                @if ($n <= 10 || $i % 3 === 0)<text x="{{ round($x + $bw / 2, 1) }}" y="160" font-size="9" text-anchor="middle" fill="#5a6682">{{ $c['label'] }}</text>@endif
            @endforeach
        </svg>
    </div>
    <div class="c"><div class="ch"><h3>Produk Terlaris</h3></div>
        <div class="tw"><table>
            <tr><th>Produk</th><th>Terjual</th><th>Pendapatan</th></tr>
            @forelse ($top as $t)
                <tr><td><div class="pc"><x-thumb :path="$t->image_path"/><div>{{ $t->product_name }}<small>SKU: {{ $t->sku }}</small></div></div></td><td>{{ $t->qty }}</td><td>{{ \App\Support\Fmt::rp($t->total) }}</td></tr>
            @empty<tr><td colspan="3">Belum ada penjualan pada rentang ini.</td></tr>@endforelse
        </table></div>
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Ringkasan Status</h3></div>
        @foreach (\App\Http\Controllers\Admin\OrderController::STATUSES as $k => $l)<div class="li"><x-badge type="order" :value="$k"/><em>{{ $statusCounts[$k] ?? 0 }}</em></div>@endforeach
    </div>
    <div class="c"><div class="ch"><h3>Metode Pembayaran</h3></div>
        @forelse ($methods as $m => $n)<div class="li"><x-icon name="card" color="#3a4660"/>{{ $m }}<em>{{ $n }}</em></div>@empty<p class="sub2">Belum ada pembayaran lunas.</p>@endforelse
    </div>
    @include('admin.partials.tip', ['text' => 'Penjualan dihitung dari pembayaran yang berstatus Dibayar pada rentang waktu terpilih.'])
</div></div>
</div>
@endsection
