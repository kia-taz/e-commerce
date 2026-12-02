@php
    $statusLabels = ['pending' => 'Menunggu pembayaran', 'processing' => 'Sedang dikemas', 'shipped' => 'Dalam pengiriman', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'];
@endphp
<span class="status status-{{ $status }}">{{ $statusLabels[$status] ?? $status }}</span>
