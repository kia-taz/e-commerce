@extends('layouts.store')

@section('title', 'Pesanan '.$order->order_number.' — Kait & Khad')

@section('content')
@php
    $labels = ['pending' => 'Menunggu pembayaran', 'processing' => 'Sedang dikemas', 'shipped' => 'Dalam pengiriman', 'completed' => 'Selesai'];
    $flow = array_keys($labels);
    $idx = array_search($order->status, $flow, true);
    $awaitingPayment = $order->status === 'pending' && $payment && $payment->status === 'pending';
@endphp
<div class="wrap page page-narrow">
    @if (session('order_created'))
        @include('storefront.partials.steps', ['current' => 3])
        <div class="done">
            <span class="done-icon" aria-hidden="true">✓</span>
            <h1>Pesananmu sudah kami terima!</h1>
            <p>Tinggal satu langkah lagi: selesaikan pembayaran di bawah.</p>
        </div>
    @else
        <p class="crumbs"><a href="{{ route('orders.index') }}">← Semua pesanan</a></p>
    @endif

    <div class="panel">
        <div class="track-head">
            <div>
                <span class="card-cat">Nomor pesanan</span>
                <h2 class="panel-title">{{ $order->order_number }}</h2>
                <p class="hint">Dipesan {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @include('storefront.partials.status-badge', ['status' => $order->status])
        </div>

        @if ($order->status === 'cancelled')
            @if ($payment?->status === 'refunded')
                <p class="hint">Pesanan ini dibatalkan karena permintaan refund disetujui. Dana dikembalikan sesuai metode pembayaranmu.</p>
            @else
                <p class="hint">Pesanan ini dibatalkan{{ $payment?->status === 'expired' ? ' karena pembayaran melewati batas waktu' : '' }}. Stok sudah dikembalikan. Kamu bisa memesan lagi kapan saja.</p>
            @endif
        @else
            <ol class="timeline">
                @foreach ($flow as $i => $step)
                    <li class="{{ $idx !== false && $i < $idx ? 'is-done' : '' }} {{ $i === $idx ? 'is-current' : '' }}">
                        <span class="steps-dot">{{ $idx !== false && $i < $idx ? '✓' : $i + 1 }}</span>
                        {{ $labels[$step] }}
                    </li>
                @endforeach
            </ol>
        @endif

        @if ($order->shipment?->tracking_number)
            <p class="address"><strong>Kurir:</strong> {{ $order->shipment->courier_name }}<br><strong>No. resi:</strong> {{ $order->shipment->tracking_number }}</p>
        @endif
    </div>

    @if ($awaitingPayment)
        @include('storefront.partials.payment-box')
    @endif

    @include('storefront.partials.refund-panel')

    @include('storefront.partials.order-summary')

    @if (session('order_created'))
        <div class="btn-row center-row">
            <a href="{{ route('orders.index') }}" class="btn btn-soft">Pesanan saya</a>
            <a href="{{ route('store.products') }}" class="btn">Lanjut belanja</a>
        </div>
    @endif
</div>
@endsection
