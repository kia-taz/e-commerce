@extends('layouts.app')
@section('title', 'Pembayaran')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Pembayaran</h1><p class="sub2">Riwayat transaksi pembayaran dari penyedia pembayaran.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="card" label="Total Transaksi" :value="$counts->sum()"/>
        <x-stat icon="card" label="Dibayar" :value="$counts['paid'] ?? 0"/>
        <x-stat icon="card" label="Pending" :value="$counts['pending'] ?? 0"/>
        <x-stat icon="card" label="Gagal / Kedaluwarsa" :value="($counts['failed'] ?? 0) + ($counts['expired'] ?? 0)"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari ID provider atau pesanan...', 'selects' => [
            'status' => ['label' => 'Semua Status', 'options' => ['paid' => 'Dibayar', 'pending' => 'Pending', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa']],
            'method' => ['label' => 'Semua Metode', 'options' => $methods->combine($methods)],
        ]])
        <div class="tw"><table>
            <tr><th>ID Provider</th><th>Pesanan</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Dibayar pada</th><th>Aksi</th></tr>
            @forelse ($payments as $p)
                <tr><td>{{ $p->provider_order_id }}</td><td>#{{ $p->order->order_number ?? '-' }}</td><td>{{ $p->payment_method }}</td><td>{{ \App\Support\Fmt::rp($p->amount) }}</td>
                    <td><x-badge type="payment" :value="$p->status"/></td><td>{{ $p->paid_at?->format('d M, H:i') ?? '-' }}</td>
                    <td><a class="lk" href="{{ route('admin.payments.show', $p) }}">Lihat</a></td></tr>
            @empty<tr><td colspan="7">Belum ada transaksi pembayaran.</td></tr>@endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $payments])
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Ringkasan Status</h3></div>
        @foreach (['pending', 'paid', 'failed', 'expired'] as $s)<div class="li"><x-badge type="payment" :value="$s"/><em>{{ $counts[$s] ?? 0 }}</em></div>@endforeach
    </div>
@include('admin.partials.tip', ['text' => 'Pembayaran pending otomatis kedaluwarsa jika tidak dibayar sesuai batas waktu dari penyedia pembayaran.'])
</div></div>
</div>
@endsection
