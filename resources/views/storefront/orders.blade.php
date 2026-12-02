@extends('layouts.store')

@section('title', 'Pesanan Saya — Kait & Khad')

@section('content')
<div class="wrap page page-narrow">
    <div class="page-head"><h1>Pesanan saya</h1><p>Pantau status pesananmu di sini.</p></div>
    @include('storefront.partials.account-nav', ['active' => 'orders'])

    @forelse ($orders as $order)
        @php($first = $order->items->first())
        <a href="{{ route('orders.show', $order->order_number) }}" class="panel order-row">
            <div>
                <strong>{{ $order->order_number }}</strong>
                <span class="hint">{{ $order->created_at->format('d/m/Y') }} · {{ $order->items->count() }} produk</span>
                <span class="order-first">{{ $first?->product_name }}@if ($order->items->count() > 1) <em>dan {{ $order->items->count() - 1 }} lainnya</em>@endif</span>
            </div>
            <div class="order-side">
                @include('storefront.partials.status-badge', ['status' => $order->status])
                <strong>Rp{{ number_format((int) $order->grand_total, 0, ',', '.') }}</strong>
            </div>
        </a>
    @empty
        <div class="empty-box">
            <h2>Belum ada pesanan</h2>
            <p>Pesanan pertamamu akan muncul di sini.</p>
            <a href="{{ route('store.products') }}" class="btn">Mulai belanja</a>
        </div>
    @endforelse
</div>
@endsection
