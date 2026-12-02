@extends('layouts.app')
@section('title', 'Semua Pesanan')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Semua Pesanan</h1><p class="sub2">Pantau dan kelola semua pesanan pelanggan dengan mudah.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="cart" label="Total Pesanan" :value="$counts->sum()"/>
        <x-stat icon="card" label="Pending" :value="$counts['pending'] ?? 0"/>
        <x-stat icon="truck" label="Dikirim" :value="$counts['shipped'] ?? 0"/>
        <x-stat icon="star" label="Selesai" :value="$counts['completed'] ?? 0"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari no. pesanan atau pelanggan...', 'selects' => [
            'status' => ['label' => 'Semua Status', 'options' => $statuses],
            'payment' => ['label' => 'Semua Pembayaran', 'options' => ['paid' => 'Dibayar', 'pending' => 'Menunggu', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa']],
            'date' => ['label' => 'Semua Tanggal', 'options' => ['today' => 'Hari ini', '7' => '7 hari terakhir', '30' => '30 hari terakhir']],
        ]])
        <div class="tw"><table>
            <tr><th>No. Pesanan</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr>
            @forelse ($orders as $o)
                <tr>
                    <td>#{{ $o->order_number }}</td><td>{{ $o->user->username ?? '-' }}</td><td>{{ $o->created_at->format('d M Y') }}</td>
                    <td>{{ \App\Support\Fmt::rp($o->grand_total) }}</td>
                    <td>@if ($o->payments->isNotEmpty())<x-badge type="payment" :value="$o->payments->sortByDesc('id')->first()->status"/>@else - @endif</td>
                    <td><x-badge type="order" :value="$o->status"/></td>
                    <td><a class="lk" href="{{ route('admin.orders.show', $o) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada pesanan. Pesanan akan muncul di sini saat pelanggan berbelanja di toko.</td></tr>
            @endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $orders])
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Status Pesanan</h3></div>
        @foreach ($statuses as $k => $l)<a class="li" style="text-decoration:none;color:inherit" href="{{ route('admin.orders.index', ['status' => $k]) }}"><x-badge type="order" :value="$k"/><em>{{ $counts[$k] ?? 0 }}</em></a>@endforeach
    </div>
    @include('admin.partials.tip', ['text' => 'Klik "Detail" untuk membuka pesanan, mengubah statusnya, dan mengisi data pengiriman.'])
</div></div>
</div>
@endsection
