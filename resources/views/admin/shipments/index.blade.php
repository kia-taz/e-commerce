@extends('layouts.app')
@section('title', 'Pengiriman')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Pengiriman</h1><p class="sub2">Lacak pengiriman dan nomor resi setiap pesanan.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="box" label="Total Pengiriman" :value="$counts->sum()"/>
        <x-stat icon="truck" label="Siap Dikirim" :value="$counts['ready to ship'] ?? 0"/>
        <x-stat icon="truck" label="Dalam Perjalanan" :value="($counts['shipped'] ?? 0) + ($counts['in transit'] ?? 0)"/>
        <x-stat icon="star" label="Terkirim" :value="$counts['delivered'] ?? 0"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari no. resi atau pesanan...', 'selects' => [
            'status' => ['label' => 'Semua Status', 'options' => \App\Http\Controllers\Admin\ShipmentController::STATUSES],
            'service' => ['label' => 'Semua Layanan', 'options' => $services->keys()->combine($services->keys())],
        ]])
        <div class="tw"><table>
            <tr><th>Pesanan</th><th>Layanan</th><th>Jenis</th><th>No. Resi</th><th>Status</th><th>Dikirim</th><th>Tiba</th><th>Aksi</th></tr>
            @forelse ($shipments as $s)
                <tr><td>#{{ $s->order->order_number ?? '-' }}</td><td>{{ $s->courier_name }}</td><td>{{ $s->service_code ?: '-' }}</td><td>{{ $s->tracking_number ?: '-' }}</td>
                    <td><x-badge type="shipment" :value="$s->status"/></td><td>{{ $s->shipped_at?->format('d M') ?? '-' }}</td><td>{{ $s->delivered_at?->format('d M') ?? '-' }}</td>
                    <td><a class="lk" href="{{ route('admin.shipments.show', $s) }}">Lihat</a></td></tr>
            @empty<tr><td colspan="8">Belum ada data pengiriman. Isi dari halaman detail pesanan.</td></tr>@endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $shipments])
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Layanan Pengiriman</h3></div>
        @forelse ($services as $name => $n)<div class="li"><x-icon name="truck" color="#3a4660"/>{{ $name }}<em>{{ $n }}</em></div>@empty<p class="sub2">Belum ada data.</p>@endforelse
    </div>
@include('admin.partials.tip', ['text' => 'Isi nomor resi lalu ubah status menjadi Dikirim agar pesanan ikut berstatus Dikirim.'])
</div></div>
</div>
@endsection
