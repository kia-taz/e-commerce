@extends('layouts.store')

@section('title', 'Keranjang — Kait & Khad')

@section('content')
<div class="wrap page">
    @include('storefront.partials.steps', ['current' => 1])
    <div class="page-head"><h1>Keranjang belanja</h1></div>

    @if ($items->isEmpty())
        <div class="empty-box">
            @include('storefront.partials.placeholder')
            <h2>Keranjangmu masih kosong</h2>
            <p>Yuk pilih benang, alat, atau karya favoritmu dulu.</p>
            <a href="{{ route('store.products') }}" class="btn">Mulai belanja</a>
        </div>
    @else
        <div class="cart-layout">
            <ul class="cart-list">
                <li class="cart-all">
                    <label class="check">
                        <input type="checkbox" data-select-all checked>
                        <span>Pilih semua <small>({{ $items->count() }} produk)</small></span>
                    </label>
                </li>
                @foreach ($items as $item)
                    @php($img = \App\Support\Store::imageForColor($item->product, $item->variant->color))
                    <li class="cart-item">
                        <label class="cart-check">
                            <input type="checkbox" name="items[]" value="{{ $item->variant->id }}" form="select-form" checked
                                   data-item data-subtotal="{{ (int) $item->subtotal }}" aria-label="Pilih {{ $item->product->name }} {{ $item->variant->variant_name }}">
                        </label>
                        <a href="{{ route('store.product', $item->product->slug) }}" class="cart-thumb tone-{{ $item->product->id % 5 }}">
                            @if ($img)<img src="{{ \App\Support\Store::imageUrl($img) }}" alt="{{ $item->product->name }}">@else @include('storefront.partials.placeholder') @endif
                        </a>
                        <div class="cart-info">
                            <a href="{{ route('store.product', $item->product->slug) }}" class="cart-name">{{ $item->product->name }}</a>
                            <span class="cart-variant">{{ $item->variant->variant_name }}</span>
                            <span class="cart-unit">Rp{{ number_format((int) ($item->variant->price), 0, ',', '.') }}</span>

                            <div class="cart-controls">
                                <form method="POST" action="{{ route('cart.update', $item->variant->id) }}">
                                    @csrf @method('PATCH')
                                    <label class="sr-only" for="qty-{{ $item->variant->id }}">Jumlah</label>
                                    <select id="qty-{{ $item->variant->id }}" name="qty" data-autosubmit>
                                        @for ($i = 1; $i <= min($item->variant->stock, config('shop.max_qty')); $i++)
                                            <option value="{{ $i }}" @selected($i === $item->qty)>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </form>
                                <form method="POST" action="{{ route('cart.destroy', $item->variant->id) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="link-btn">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <strong class="cart-sub">Rp{{ number_format((int) ($item->subtotal), 0, ',', '.') }}</strong>
                    </li>
                @endforeach
            </ul>

            <aside class="summary" data-summary data-ship-free="{{ \App\Support\StoreSettings::freeShippingMin() }}">
                <h2>Ringkasan</h2>
                <p class="hint" data-selected-info></p>
                <dl>
                    <div><dt>Subtotal</dt><dd data-subtotal-out>Rp0</dd></div>
                </dl>
                <p class="hint">Ongkir dihitung di langkah berikutnya, sesuai alamat tujuanmu.</p>
                <p class="hint hint-free" data-free-hint hidden></p>

                @error('items')<p class="error" role="alert" style="margin-bottom:10px">{{ $message }}</p>@enderror
                <form id="select-form" method="POST" action="{{ route('cart.select') }}">
                    @csrf
                    <button type="submit" class="btn btn-lg btn-block" data-checkout-btn>Lanjut ke checkout</button>
                </form>
                <p class="hint center-text" style="margin-top:10px">Produk yang tidak dipilih tetap tersimpan di keranjang.</p>
                <a href="{{ route('store.products') }}" class="text-link center">← Lanjut belanja</a>
            </aside>
        </div>
    @endif
</div>
@endsection
