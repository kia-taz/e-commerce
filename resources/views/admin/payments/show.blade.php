@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>{{ $payment->provider_order_id }}</h1><p class="sub2">{{ $payment->provider }} &middot; <x-badge type="payment" :value="$payment->status"/></p></div>
    <a class="btn o" href="{{ route('admin.payments.index') }}" style="text-decoration:none">Kembali</a></div>
<div class="cols"><div>
    <div class="c"><div class="ch"><h3>Rincian</h3></div>
        <div class="r"><span>Pesanan</span><span>@if ($payment->order)<a class="lk" href="{{ route('admin.orders.show', $payment->order) }}">#{{ $payment->order->order_number }}</a>@else - @endif</span></div>
        <div class="r"><span>Pelanggan</span><span>{{ $payment->order->user->username ?? '-' }}</span></div>
        <div class="r"><span>Metode</span><span>{{ $payment->payment_method }}</span></div>
        <div class="r"><span>Jumlah</span><b>{{ \App\Support\Fmt::rp($payment->amount) }}</b></div>
        <div class="r"><span>ID transaksi</span><span>{{ $payment->provider_transaction_id ?: '-' }}</span></div>
        <div class="r"><span>Kode pembayaran</span><span>{{ $payment->payment_code ?: '-' }}</span></div>
        <div class="r"><span>Dibayar pada</span><span>{{ $payment->paid_at?->format('d M Y, H:i') ?? '-' }}</span></div>
    </div>
    @if ($payment->payment_details)
        <div class="c"><div class="ch"><h3>Detail dari penyedia</h3></div><pre style="margin:0;font-size:12px;white-space:pre-wrap">{{ json_encode($payment->payment_details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></div>
    @endif
</div>
<div>
    <form class="c" method="post" action="{{ route('admin.payments.status', $payment) }}">@csrf @method('PATCH')
        <div class="ch"><h3>Ubah Status</h3></div>
        <select name="status">@foreach (['pending' => 'Pending', 'paid' => 'Dibayar', 'failed' => 'Gagal', 'expired' => 'Kedaluwarsa'] as $k => $l)<option value="{{ $k }}" @selected($payment->status === $k)>{{ $l }}</option>@endforeach</select>
        <button class="btn">Simpan</button>
        <p class="sub2" style="font-size:12px;margin-top:10px">Menandai pembayaran sebagai Dibayar akan memindahkan pesanan pending menjadi Diproses.</p>
    </form>
</div></div>
</div>
@endsection
