{{-- Petunjuk pembayaran. Butuh: $order, $payment, $details, $sandbox --}}
@php
    $type = $details['type'] ?? null;
    $expires = ! empty($details['expires_at']) ? \Illuminate\Support\Carbon::parse($details['expires_at']) : null;
@endphp
<div class="panel panel-pay" id="bayar">
    <h2 class="panel-title">Bayar dengan {{ $details['label'] ?? 'pembayaran' }}</h2>

    @if ($sandbox)
        <p class="sandbox-note">Mode simulasi: ini bukan pembayaran sungguhan, hanya untuk uji coba toko.</p>
    @endif

    <p class="pay-total">Total yang harus dibayar <strong>Rp{{ number_format((int) $order->grand_total, 0, ',', '.') }}</strong></p>
    @if ($expires)
        <p class="hint">Bayar sebelum {{ $expires->timezone(config('app.timezone'))->format('d/m/Y H:i') }}. Lewat batas itu pesanan dibatalkan otomatis.</p>
    @endif

    @if ($type === 'va')
        <div class="bank">
            <span>Nomor Virtual Account</span>
            <strong>{{ $payment->payment_code }}</strong>
            <button type="button" class="btn btn-sm btn-soft" data-copy="{{ $payment->payment_code }}">Salin nomor</button>
        </div>
        <ol class="pay-steps">
            <li>Buka ATM, m-banking, atau internet banking.</li>
            <li>Pilih menu <strong>Transfer → Virtual Account</strong> dan masukkan nomor di atas.</li>
            <li>Pastikan nominal sesuai, lalu konfirmasi. Status pesanan akan berubah otomatis.</li>
        </ol>
    @elseif ($type === 'qris')
        <div class="qr-box">
            @if (! empty($details['qr_url']))
                <img src="{{ $details['qr_url'] }}" alt="Kode QRIS pesanan {{ $order->order_number }}">
            @else
                <span>Kode QR tampil di sini setelah toko terhubung ke penyedia pembayaran</span>
            @endif
        </div>
        <ol class="pay-steps">
            <li>Buka aplikasi bank atau e-wallet yang mendukung QRIS.</li>
            <li>Pilih <strong>Scan / Bayar</strong>, lalu arahkan kamera ke kode QR.</li>
            <li>Cek nominalnya, lalu konfirmasi pembayaran.</li>
        </ol>
    @else
        <ol class="pay-steps">
            <li>Tekan tombol di bawah untuk membuka aplikasi {{ $details['label'] ?? 'e-wallet' }}.</li>
            <li>Cek nominalnya, lalu konfirmasi pembayaran.</li>
        </ol>
        @if ($payment->checkout_url)
            <a class="btn btn-block" href="{{ $payment->checkout_url }}" target="_blank" rel="noopener">Buka {{ $details['label'] ?? 'e-wallet' }}</a>
        @endif
    @endif

    @if ($sandbox)
        <form method="POST" action="{{ route('orders.simulate', $order->order_number) }}" style="margin-top:14px">
            @csrf
            <button type="submit" class="btn btn-block btn-soft">Simulasi: tandai sudah dibayar</button>
        </form>
    @endif
</div>
