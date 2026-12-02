@props(['type', 'value'])
@php
$m = [
    'order' => ['pending' => ['wn', 'Pending'], 'processing' => ['bl', 'Diproses'], 'shipped' => ['pu', 'Dikirim'], 'completed' => ['ok', 'Selesai'], 'cancelled' => ['rd', 'Dibatalkan']],
    'payment' => ['pending' => ['wn', 'Pending'], 'paid' => ['ok', 'Dibayar'], 'failed' => ['rd', 'Gagal'], 'expired' => ['rd', 'Kedaluwarsa']],
    'shipment' => ['pending' => ['wn', 'Pending'], 'ready to ship' => ['bl', 'Siap Dikirim'], 'shipped' => ['pu', 'Dikirim'], 'in transit' => ['pu', 'Dalam Perjalanan'], 'delivered' => ['ok', 'Terkirim'], 'failed' => ['rd', 'Gagal'], 'returned' => ['rd', 'Dikembalikan'], 'cancelled' => ['rd', 'Dibatalkan']],
    'user' => ['active' => ['ok', 'Aktif'], 'suspended' => ['wn', 'Ditangguhkan'], 'disabled' => ['rd', 'Nonaktif']],
    'product' => ['active' => ['ok', 'Aktif'], 'draft' => ['gy', 'Draft'], 'archived' => ['rd', 'Arsip']],
    'review' => ['published' => ['ok', 'Tayang'], 'pending' => ['wn', 'Menunggu'], 'hidden' => ['gy', 'Disembunyikan']],
];
[$c, $l] = $m[$type][$value] ?? ['gy', $value];
@endphp
<span class="t {{ $c }}">{{ $l }}</span>
