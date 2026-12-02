@extends('layouts.app')
@section('title', 'Detail Pesanan')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
@php $payment = $order->payments->sortByDesc('id')->first(); $a = $order->orderAddress; @endphp
<div class="hd"><div><h1>#{{ $order->order_number }}</h1><p class="sub2">{{ $order->created_at->format('d M Y, H:i') }} &middot; <x-badge type="order" :value="$order->status"/></p></div>
    <a class="btn o" href="{{ route('admin.orders.index') }}" style="text-decoration:none">Kembali</a></div>
<div class="cols"><div>
    <div class="c"><div class="ch"><h3>Item Pesanan</h3></div>
        <div class="tw"><table>
            <tr><th>Produk</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
            @foreach ($order->items as $i)
                <tr><td><div class="pc"><x-thumb :path="$i->image_path"/><div>{{ $i->product_name }} &middot; {{ $i->variant_name }}<small>SKU: {{ $i->sku }}</small></div></div></td>
                    <td>{{ \App\Support\Fmt::rp($i->unit_price) }}</td><td>{{ $i->quantity }}</td><td>{{ \App\Support\Fmt::rp($i->subtotal) }}</td></tr>
            @endforeach
        </table></div>
        <div style="margin-top:14px">
            <div class="r"><span>Subtotal</span><span>{{ \App\Support\Fmt::rp($order->subtotal) }}</span></div>
            <div class="r"><span>Diskon</span><span>{{ \App\Support\Fmt::rp($order->discount_amount) }}</span></div>
            <div class="r"><span>Ongkir</span><span>{{ \App\Support\Fmt::rp($order->shipping_cost) }}</span></div>
            <div class="r"><b>Grand Total</b><b>{{ \App\Support\Fmt::rp($order->grand_total) }}</b></div>
        </div>
    </div>
    <div class="c"><div class="ch"><h3>Catatan Pelanggan</h3></div><p style="margin:0;font-size:13px">{{ $order->customer_note ?: '-' }}</p></div>
</div>
<div>
    <form class="c" method="post" action="{{ route('admin.orders.status', $order) }}">@csrf @method('PATCH')
        <div class="ch"><h3>Ubah Status</h3></div>
        <select name="status">@foreach ($statuses as $k => $l)<option value="{{ $k }}" @selected($order->status === $k)>{{ $l }}</option>@endforeach</select>
        <button class="btn">Simpan Status</button>
    </form>
    <div class="c"><div class="ch"><h3>Pelanggan</h3></div>
        <p style="margin:0;font-size:13px;line-height:1.7">{{ $order->user->username ?? '-' }}<br>{{ $order->user->email ?? '' }}</p></div>
    <div class="c"><div class="ch"><h3>Alamat Pengiriman</h3></div>
        @if ($a)<p style="margin:0;font-size:13px;line-height:1.7">{{ $a->recipient_name }}<br>{{ $a->recipient_phone }}<br>{{ $a->address_line }}, {{ $a->distric }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}</p>@else<p class="sub2">-</p>@endif</div>
    <div class="c"><div class="ch"><h3>Pembayaran</h3></div>
        @forelse ($order->payments as $p)
            <p style="margin:0 0 8px;font-size:13px;line-height:1.7">{{ $p->provider }} &middot; {{ $p->payment_method }}<br>{{ \App\Support\Fmt::rp($p->amount) }} <x-badge type="payment" :value="$p->status"/> <a class="lk" href="{{ route('admin.payments.show', $p) }}">Detail</a></p>
        @empty<p class="sub2">Belum ada pembayaran.</p>@endforelse
    </div>
    <div class="c"><div class="ch"><h3>Pengiriman</h3>@if ($order->shipment)<a href="{{ route('admin.shipments.show', $order->shipment) }}">Kelola</a>@endif</div>
        @if ($order->shipment)
            <p style="margin:0 0 12px;font-size:13px;line-height:1.7">{{ $order->shipment->courier_name }} {{ $order->shipment->service_code }}<br>Resi: {{ $order->shipment->tracking_number ?: '-' }}<br><x-badge type="shipment" :value="$order->shipment->status"/></p>
        @endif
        <form method="post" action="{{ route('admin.orders.shipment', $order) }}">@csrf
        <label for="courier_name">Layanan pengiriman</label>
        <select id="courier_name" name="courier_name" required>
            <option value="">Pilih Jasa Pengiriman</option>
            <option value="JNE" {{ old('courier_name', $order->shipment->courier_name ?? '') == 'JNE' ? 'selected' : '' }}>JNE</option>
            <option value="J&T" {{ old('courier_name', $order->shipment->courier_name ?? '') == 'J&T' ? 'selected' : '' }}>J&T</option>
            <option value="SiCepat" {{ old('courier_name', $order->shipment->courier_name ?? '') == 'SiCepat' ? 'selected' : '' }}>SiCepat</option>
            <option value="AnterAja" {{ old('courier_name', $order->shipment->courier_name ?? '') == 'AnterAja' ? 'selected' : '' }}>AnterAja</option>
            <option value="POS Indonesia" {{ old('courier_name', $order->shipment->courier_name ?? '') == 'POS Indonesia' ? 'selected' : '' }}>POS Indonesia</option>
        </select>

        <label for="service_code">Jenis layanan</label>
        <select id="service_code" name="service_code">
            <option value="">Pilih jenis layanan</option>
            <option value="REG" {{ old('service_code', $order->shipment->service_code ?? '') == 'REG' ? 'selected' : '' }}>REG</option>
            <option value="YES" {{ old('service_code', $order->shipment->service_code ?? '') == 'YES' ? 'selected' : '' }}>YES</option>
            <option value="EZ" {{ old('service_code', $order->shipment->service_code ?? '') == 'EZ' ? 'selected' : '' }}>EZ</option>
            <option value="BEST" {{ old('service_code', $order->shipment->service_code ?? '') == 'BEST' ? 'selected' : '' }}>BEST</option>
        </select>

        <label for="tracking_number">No. resi</label>
        <input id="tracking_number" name="tracking_number"
            value="{{ old('tracking_number', $order->shipment->tracking_number ?? '') }}">

        <button class="btn">
            {{ $order->shipment ? 'Perbarui Pengiriman' : 'Simpan Pengiriman' }}
        </button>
    </form>
    </div>
</div></div>
</div>
@endsection
