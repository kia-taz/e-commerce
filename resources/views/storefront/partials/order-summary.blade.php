{{-- Rincian pesanan. Dipakai di halaman konfirmasi dan lacak pesanan. --}}
<div class="panel">
    <h2 class="panel-title">Rincian pesanan</h2>
    <ul class="mini-list">
        @foreach ($order->items as $item)
            <li>
                <span>{{ $item->product_name }}<small>{{ $item->variant_name }} × {{ $item->quantity }}</small></span>
                <strong>Rp{{ number_format((int) ($item->subtotal), 0, ',', '.') }}</strong>
            </li>
        @endforeach
    </ul>
    <dl class="totals">
        <div><dt>Subtotal</dt><dd>Rp{{ number_format((int) ($order->subtotal), 0, ',', '.') }}</dd></div>
        <div><dt>Ongkir</dt><dd>{{ $order->shipping_cost === 0 ? 'Gratis' : 'Rp'.number_format($order->shipping_cost, 0, ',', '.') }}</dd></div>
        <div class="total"><dt>Total</dt><dd>Rp{{ number_format((int) ($order->grand_total), 0, ',', '.') }}</dd></div>
    </dl>
</div>
<div class="panel">
    <h2 class="panel-title">Dikirim ke</h2>
    <p class="address">
        <strong>{{ $order->orderAddress->recipient_name }}</strong> · {{ $order->orderAddress->recipient_phone }}<br>
        {{ $order->orderAddress->address_line }}<br>
        {{ $order->orderAddress->distric }}, {{ $order->orderAddress->city }}, {{ $order->orderAddress->province }} {{ $order->orderAddress->postal_code }}
    </p>
</div>
