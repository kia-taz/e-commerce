@extends('layouts.store')

@section('title', 'Lacak Pesanan — Kait & Khad')

@section('content')
@php
    $labels = [
        'pending' => 'Menunggu pembayaran',
        'processing' => 'Sedang dikemas',
        'shipped' => 'Dalam pengiriman',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];
    $flow = ['pending', 'processing', 'shipped', 'completed'];
@endphp
<div class="wrap page page-narrow">
    <div class="page-head">
        <h1>Lacak pesanan</h1>
        <p>Masukkan nomor pesanan dan email yang kamu pakai saat belanja.</p>
    </div>

    <form method="GET" action="{{ route('track') }}" class="panel form">
        <div class="form-row">
            <div class="field">
                <label for="nomor">Nomor pesanan</label>
                <input id="nomor" name="nomor" value="{{ $number }}" placeholder="KK261113-AB12" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ $email }}" required>
            </div>
        </div>
        <button type="submit" class="btn">Cari pesanan</button>
    </form>

    @if ($searched && ! $order)
        <p class="notice notice-error" role="alert">Pesanan tidak ditemukan. Cek lagi nomor pesanan dan emailnya ya.</p>
    @endif

    @if ($order)
        @php
            $payment = $order->payments->sortByDesc('id')->first();
            $idx = array_search($order->status, $flow, true);
        @endphp

        <div class="panel">
            <div class="track-head">
                <div>
                    <span class="card-cat">Nomor pesanan</span>
                    <h2 class="panel-title">{{ $order->order_number }}</h2>
                </div>
                <span class="status status-{{ $order->status }}">{{ $labels[$order->status] ?? $order->status }}</span>
            </div>

            @if ($order->status === 'cancelled')
                <p class="hint">Pesanan ini dibatalkan. Ada pertanyaan? Hubungi kami lewat WhatsApp.</p>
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

        @if ($order->status === 'pending' && $payment?->status === 'pending')
            @include('storefront.partials.payment-box')
        @endif

        @include('storefront.partials.order-summary')
    @endif
</div>
@endsection
