@extends('layouts.app')
@section('title', 'Detail Pengiriman')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
@php $a = $shipment->order->orderAddress ?? null; @endphp
<div class="hd"><div><h1>Pengiriman #{{ $shipment->order->order_number ?? '' }}</h1><p class="sub2"><x-badge type="shipment" :value="$shipment->status"/></p></div>
    <a class="btn o" href="{{ route('admin.shipments.index') }}" style="text-decoration:none">Kembali</a></div>
<div class="cols"><div>
    <form class="c" method="post" action="{{ route('admin.shipments.update', $shipment) }}">@csrf @method('PUT')
        <div class="ch"><h3>Data Pengiriman</h3></div>
        <label for="courier_name">Layanan pengiriman</label><input id="courier_name" name="courier_name" value="{{ old('courier_name', $shipment->courier_name) }}" required>
        <label for="service_code">Jenis layanan</label><input id="service_code" name="service_code" value="{{ old('service_code', $shipment->service_code) }}">
        <label for="tracking_number">No. resi</label><input id="tracking_number" name="tracking_number" value="{{ old('tracking_number', $shipment->tracking_number) }}">
        <label for="status">Status</label>
        <select id="status" name="status">@foreach ($statuses as $k => $l)<option value="{{ $k }}" @selected(old('status', $shipment->status) === $k)>{{ $l }}</option>@endforeach</select>
        <button class="btn">Simpan</button>
    </form>
</div>
<div>
    <div class="c"><div class="ch"><h3>Pesanan</h3></div>
        @if ($shipment->order)<p style="margin:0;font-size:13px;line-height:1.7"><a class="lk" href="{{ route('admin.orders.show', $shipment->order) }}">#{{ $shipment->order->order_number }}</a><br>{{ $shipment->order->user->username ?? '-' }}</p>@endif</div>
    <div class="c"><div class="ch"><h3>Alamat Tujuan</h3></div>
        @if ($a)<p style="margin:0;font-size:13px;line-height:1.7">{{ $a->recipient_name }}<br>{{ $a->recipient_phone }}<br>{{ $a->address_line }}, {{ $a->distric }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}</p>@else<p class="sub2">-</p>@endif</div>
    <div class="c"><div class="ch"><h3>Waktu</h3></div><p style="margin:0;font-size:13px;line-height:1.7">Dikirim: {{ $shipment->shipped_at?->format('d M Y, H:i') ?? '-' }}<br>Tiba: {{ $shipment->delivered_at?->format('d M Y, H:i') ?? '-' }}</p></div>
</div></div>
</div>
@endsection
