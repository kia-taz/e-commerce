@extends('layouts.store')

@section('title', 'Checkout — Kait & Khad')

@section('content')
<div class="wrap page">
    @include('storefront.partials.steps', ['current' => 2])
    <div class="page-head">
        <h1>Alamat & pembayaran</h1>
        <p>Pilih alamat tersimpan dan cara bayar. Tidak perlu mengetik ulang.</p>
    </div>

    @if ($errors->any())
        <div class="notice notice-error" role="alert">
            Ada yang belum lengkap, cek lagi ya.
            @error('cart')<br>{{ $message }}@enderror
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="cart-layout">
        <form method="POST" action="{{ route('checkout.store') }}" class="form" id="checkout-form" novalidate>
            @csrf

            <fieldset class="panel">
                <legend>1. Alamat pengiriman</legend>
                <div class="field">
                    <label class="sr-only" for="address_id">Pilih alamat</label>
                    <select id="address_id" name="address_id" class="select-full @error('address_id') has-error @enderror" data-address-select>
                        @foreach ($addresses as $a)
                            <option value="{{ $a->id }}" data-ship="{{ (int) $shipByAddress[$a->id] }}" @selected($a->id === $selectedId)>
                                {{ $a->label ?: 'Alamat' }} · {{ $a->recipient_name }}, {{ $a->city }}{{ $a->is_default ? ' (Utama)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('address_id')<p class="error">{{ $message }}</p>@enderror
                </div>

                @foreach ($addresses as $a)
                    <div class="addr-preview" data-addr="{{ $a->id }}" @if ($a->id !== $selectedId) hidden @endif>
                        <p class="address">
                            <strong>{{ $a->recipient_name }}</strong> · {{ $a->num_phone }}<br>
                            {{ $a->address_line }}<br>
                            {{ $a->district }}, {{ $a->city }}, {{ $a->province }} {{ $a->postal_code }}
                        </p>
                    </div>
                @endforeach

                <div class="addr-links">
                    <a class="text-link" href="{{ route('addresses.create', ['next' => 'checkout']) }}">+ Tambah alamat baru</a>
                    <a class="text-link" href="{{ route('addresses.index') }}">Kelola alamat</a>
                </div>
            </fieldset>

            <fieldset class="panel">
                <legend>2. Metode pembayaran</legend>
                @error('payment_method')<p class="error" style="margin-bottom:10px">{{ $message }}</p>@enderror

                @foreach ($groups as $group)
                    <div class="pay-group">
                        <h3>{{ $group['label'] }}</h3>
                        <p class="hint">{{ $group['hint'] }}</p>
                        <div class="pay-options">
                            @foreach ($group['methods'] as $key => $label)
                                <label class="pay-option">
                                    <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method') === $key) required>
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </fieldset>

            <fieldset class="panel">
                <legend>3. Catatan <span class="opt">(boleh dikosongkan)</span></legend>
                <div class="field">
                    <label class="sr-only" for="note">Catatan untuk penjual</label>
                    <textarea id="note" name="note" rows="2" placeholder="Misalnya: tolong dibungkus kado">{{ old('note') }}</textarea>
                </div>
            </fieldset>

            <button type="submit" class="btn btn-lg btn-block" data-once>Buat pesanan</button>
        </form>

        <aside class="summary" data-checkout-summary data-subtotal="{{ (int) $subtotal }}">
            <h2>Pesananmu</h2>
            <ul class="mini-list">
                @foreach ($items as $item)
                    <li>
                        <span>{{ $item->product->name }}<small>{{ $item->variant->variant_name }} × {{ $item->qty }}</small></span>
                        <strong>Rp{{ number_format((int) $item->subtotal, 0, ',', '.') }}</strong>
                    </li>
                @endforeach
            </ul>
            <dl>
                <div><dt>Subtotal</dt><dd>Rp{{ number_format($subtotal, 0, ',', '.') }}</dd></div>
                <div><dt>Ongkir</dt><dd data-ship-out>{{ $shipping === 0 ? 'Gratis' : 'Rp'.number_format($shipping, 0, ',', '.') }}</dd></div>
                <div class="total"><dt>Total</dt><dd data-total-out>Rp{{ number_format($total, 0, ',', '.') }}</dd></div>
            </dl>
            <a href="{{ route('cart.index') }}" class="text-link center">← Ubah keranjang</a>
        </aside>
    </div>
</div>
@endsection
