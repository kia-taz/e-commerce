@extends('layouts.store')

@section('title', 'Pesanan dibuat — Kait & Khad')

@section('content')
<div class="wrap page page-narrow">
    @include('storefront.partials.steps', ['current' => 3])

    <div class="done">
        <span class="done-icon" aria-hidden="true">✓</span>
        <h1>Pesananmu sudah kami terima!</h1>
        <p>Terima kasih, {{ $order->orderAddress->recipient_name }}. Tinggal satu langkah lagi: transfer pembayaran.</p>
        <p class="order-no">Nomor pesanan <strong>{{ $order->order_number }}</strong></p>
        <p class="hint">Simpan nomor ini untuk melacak pesananmu di menu “Lacak Pesanan”.</p>
    </div>

    @include('storefront.partials.payment-box')
    @include('storefront.partials.order-summary')

    <div class="btn-row center-row">
        <a href="{{ route('track', ['nomor' => $order->order_number, 'email' => $order->user->email]) }}" class="btn btn-soft">Lacak pesanan</a>
        <a href="{{ route('store.products') }}" class="btn">Lanjut belanja</a>
    </div>
</div>
@endsection
