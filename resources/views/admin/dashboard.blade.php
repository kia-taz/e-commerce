@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
@php
    $max = max(1, $chart->max('value'));
    $pts = $chart->values()->map(fn ($c, $i) => [20 + $i * 63, round(140 - ($c['value'] / $max) * 110)]);
    $totalOrders = max(1, $statusCounts->sum());
    $palette = ['pending' => '#f6b93b', 'processing' => '#2f6fed', 'shipped' => '#8b5cf6', 'completed' => '#4caf7d', 'cancelled' => '#ef5350'];
    $labels = ['pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];
    $cum = 0;
    $catMax = max(1, (int) ($byCategory->max('total') ?? 1));
@endphp
<div class="cols"><div>
    <div class="hd"><div><h1>Dashboard</h1><p class="sub2">Selamat datang, {{ auth()->user()->username }}!</p></div><span class="sub2">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span></div>
    <div class="st">
        <x-stat icon="cart" label="Total Pesanan" :value="$stats['orders'][0]" :trend="$stats['orders'][1]"/>
        <x-stat icon="user" label="Total Pelanggan" :value="$stats['customers'][0]" :trend="$stats['customers'][1]"/>
        <x-stat icon="box" label="Total Produk" :value="$stats['products'][0]" :trend="$stats['products'][1]"/>
        <x-stat icon="card" label="Pendapatan" :value="\App\Support\Fmt::rpShort($stats['revenue'][0])" :trend="$stats['revenue'][1]"/>
    </div>
    <div class="g2c">
        <div class="c"><div class="ch"><h3>Grafik Pesanan 7 Hari Terakhir</h3></div>
            <svg viewBox="0 0 440 170" width="100%" role="img" aria-label="Grafik pesanan 7 hari terakhir">
                <polyline points="{{ $pts->map(fn ($p) => $p[0] . ',' . $p[1])->implode(' ') }}" fill="none" stroke="#2f6fed" stroke-width="2"/>
                @foreach ($pts as $i => $p)
                    <circle cx="{{ $p[0] }}" cy="{{ $p[1] }}" r="3.5" fill="#2f6fed"><title>{{ $chart[$i]['value'] }} pesanan</title></circle>
                    <text x="{{ $p[0] }}" y="158" font-size="10" fill="#5a6682" text-anchor="middle">{{ $chart[$i]['label'] }}</text>
                @endforeach
            </svg>
        </div>
        <div class="c"><div class="ch"><h3>Status Pesanan</h3></div>
            <div style="display:flex;gap:16px;align-items:center">
                <svg viewBox="0 0 140 140" width="140" height="140" role="img" aria-label="Status pesanan">
                    @if ($statusCounts->sum() === 0)
                        <circle cx="70" cy="70" r="50" fill="none" stroke="#e6efff" stroke-width="18"/>
                    @endif
                    @foreach ($palette as $s => $color)
                        @php $len = ($statusCounts[$s] ?? 0) / $totalOrders * 314.16; @endphp
                        @if ($len > 0)
                            <circle cx="70" cy="70" r="50" fill="none" stroke="{{ $color }}" stroke-width="18" stroke-dasharray="{{ round($len, 1) }} 314.16" stroke-dashoffset="-{{ round($cum, 1) }}" transform="rotate(-90 70 70)"/>
                            @php $cum += $len; @endphp
                        @endif
                    @endforeach
                    <text x="70" y="72" font-size="20" font-weight="700" text-anchor="middle" fill="#14213d">{{ $statusCounts->sum() }}</text>
                    <text x="70" y="88" font-size="9" text-anchor="middle" fill="#5a6682">Total Pesanan</text>
                </svg>
                <div style="flex:1">
                    @foreach ($palette as $s => $color)
                        <div class="li"><i style="width:10px;height:10px;border-radius:50%;background:{{ $color }}"></i>{{ $labels[$s] }}<em>{{ $statusCounts[$s] ?? 0 }}</em></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="g2b">
        <div class="c"><div class="ch"><h3>Produk Terbaru</h3><a href="{{ route('admin.products.index') }}">Lihat Semua</a></div>
            <div class="tw"><table>
                <tr><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr>
                @forelse ($recentProducts as $p)
                    <tr>
                        <td><x-thumb :path="$p->images->sortByDesc('is_primary')->first()?->image_path" :size="44"/></td>
                        <td>{{ $p->name }}</td><td>{{ $p->category->name }}</td>
                        <td>{{ \App\Support\Fmt::rp($p->variants_min_price) }}</td><td>{{ $p->variants_sum_stock ?? 0 }}</td>
                        <td><x-badge type="product" :value="$p->status"/></td>
                        <td><a href="{{ route('admin.products.edit', $p) }}" style="color:#2457c5;text-decoration:none">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada produk. <a href="{{ route('admin.products.create') }}" style="color:#2457c5">Tambah produk pertama</a>.</td></tr>
                @endforelse
            </table></div>
        </div>
        <div class="c"><div class="ch"><h3>Pesanan per Kategori</h3></div>
            @forelse ($byCategory as $row)
                <div style="margin-bottom:12px;font-size:13px">
                    <div style="display:flex;justify-content:space-between;margin-bottom:4px"><span>{{ $row->name }}</span><span>{{ $row->total }}</span></div>
                    <div style="height:6px;border-radius:99px;background:#e6efff"><div style="height:6px;border-radius:99px;background:#2f6fed;width:{{ round($row->total / $catMax * 100) }}%"></div></div>
                </div>
            @empty
                <p class="sub2">Belum ada data pesanan.</p>
            @endforelse
        </div>
    </div>
</div>
<div style="margin-top:68px">
    <div class="c"><div class="ch"><h3>Pesanan Terbaru</h3><a href="{{ route('admin.orders.index') }}">Lihat Semua</a></div>
        @forelse ($recentOrders as $o)
            <a href="{{ route('admin.orders.show', $o) }}" class="li" style="text-decoration:none;color:inherit">
                <div>#{{ $o->order_number }}<br><span style="color:#5a6682;font-size:12px">{{ $o->user->username ?? '-' }} &middot; {{ \App\Support\Fmt::rp($o->grand_total) }} &middot; {{ $o->created_at->locale('id')->diffForHumans() }}</span></div>
                <em><x-badge type="order" :value="$o->status"/></em>
            </a>
        @empty
            <p class="sub2">Belum ada pesanan.</p>
        @endforelse
    </div>
    <div class="c"><div class="ch"><h3>Aksi Cepat</h3></div>
        @foreach ([['box', 'Tambah Produk', route('admin.products.create')], ['folder', 'Kelola Kategori', route('admin.categories.index')], ['cart', 'Lihat Semua Pesanan', route('admin.orders.index')], ['user', 'Kelola Pelanggan', route('admin.customers.index')], ['truck', 'Cek Pengiriman', route('admin.shipments.index')]] as [$ic, $label, $url])
            <a href="{{ $url }}" class="btn o" style="display:flex;gap:12px;align-items:center;margin-bottom:10px;text-decoration:none;background:#eaf1ff;border-color:#d6e3fb"><x-icon :name="$ic" color="#2f6fed"/>{{ $label }}</a>
        @endforeach
    </div>
</div></div>
</div>
@endsection
