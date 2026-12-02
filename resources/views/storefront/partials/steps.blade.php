{{-- Penunjuk langkah belanja. $current = 1 (keranjang), 2 (data & alamat), 3 (selesai) --}}
<ol class="steps" aria-label="Langkah belanja">
    @foreach ([1 => 'Keranjang', 2 => 'Alamat & metode bayar', 3 => 'Bayar'] as $n => $label)
        <li class="{{ $n < $current ? 'is-done' : '' }} {{ $n === $current ? 'is-current' : '' }}" @if ($n === $current) aria-current="step" @endif>
            <span class="steps-dot">{{ $n < $current ? '✓' : $n }}</span> {{ $label }}
        </li>
    @endforeach
</ol>
