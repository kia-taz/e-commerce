@extends('layouts.store')

@section('title', $product->name.' — Kait & Khad')
@section('description', \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 150))

@section('content')
@php
    $variants = $product->variants;

    // Warna dan ukuran dipilih TERPISAH. Kalau varian tidak punya warna/ukuran sama sekali
    // (hanya nama varian), tampil sebagai satu kelompok "Pilihan".
    $legacy = $variants->count() > 1 && $variants->contains(fn ($v) => blank($v->color) && blank($v->size));
    $showC = $legacy || $variants->contains(fn ($v) => filled($v->color));
    $showS = ! $legacy && $variants->contains(fn ($v) => filled($v->size));
    $labelC = $legacy ? 'Pilihan' : 'Warna';
    // "Nila" dan "nila" dianggap satu pilihan yang sama
    $canonMap = ['c' => [], 's' => []];
    $canon = function (string $kind, $val) use (&$canonMap) {
        $val = trim(preg_replace('/\s+/', ' ', (string) $val));

        return $val === '' ? null : ($canonMap[$kind][mb_strtolower($val)] ??= $val);
    };
    $keyC = fn ($v) => $legacy ? $v->variant_name : $canon('c', $v->color);
    $keyS = fn ($v) => $legacy ? null : $canon('s', $v->size);

    $general = \App\Support\Store::generalImages($product);
    $colors = $variants->map($keyC)->filter()->unique()->values();
    $sizes = $variants->map($keyS)->filter()->unique()->values();
    $sizeOrder = ['XXS', 'XS', 'S', 'M', 'L', 'XL', 'XXL', 'XXXL', '2XL', '3XL', '4XL'];
    $sizes = $sizes->sortBy(function ($s, $i) use ($sizeOrder) {
        $p = array_search(mb_strtoupper($s), $sizeOrder, true);

        return [$p === false ? 999 : $p, $i];
    })->values();

    $byColor = [];
    foreach ($colors as $c) {
        $list = \App\Support\Store::imagesForColor($product, $c);
        if ($list->isNotEmpty()) {
            $byColor[$c] = $list->map(fn ($i) => \App\Support\Store::imageUrl($i))->all();
        }
    }

    $payload = [
        'variants' => $variants->map(fn ($v) => ['id' => $v->id, 'c' => $keyC($v), 's' => $keyS($v), 'price' => (int) $v->price, 'stock' => (int) $v->stock])->values()->all(),
        'general' => $general->map(fn ($i) => \App\Support\Store::imageUrl($i))->values()->all(),
        'byColor' => (object) $byColor,
        'showC' => $showC, 'showS' => $showS, 'labelC' => $labelC,
        'max' => (int) config('shop.max_qty'),
    ];
    $minP = $variants->min('price');
    $maxP = $variants->max('price');
    $anyStock = $variants->sum('stock') > 0;
@endphp
<div class="wrap page">
    <nav class="crumbs" aria-label="Jejak halaman">
        <a href="{{ route('store.home') }}">Beranda</a> /
        <a href="{{ route('store.products') }}">Produk</a> /
        <a href="{{ route('store.products', ['kategori' => $product->category?->slug]) }}">{{ $product->category?->name }}</a>
    </nav>

    <div class="detail">
        {{-- Foto: foto utama, lalu berganti ke foto warna yang dipilih --}}
        <div class="gallery">
            <div class="gallery-main tone-{{ $product->id % 5 }}">
                @if ($general->isNotEmpty())
                    <img src="{{ \App\Support\Store::imageUrl($general->first()) }}" alt="{{ $product->name }}" id="gallery-main">
                @else
                    @include('storefront.partials.placeholder')
                @endif
            </div>
            <div class="gallery-thumbs" id="gallery-thumbs">
                @if ($general->count() > 1)
                    @foreach ($general as $image)
                        <button type="button" data-thumb="{{ \App\Support\Store::imageUrl($image) }}" aria-label="Foto {{ $loop->iteration }}"><img src="{{ \App\Support\Store::imageUrl($image) }}" alt=""></button>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Info & beli --}}
        <div class="detail-info">
            <span class="card-cat">{{ $product->category?->name }}</span>
            <h1>{{ $product->name }}</h1>
            <p class="detail-price" id="price">
                @if ($minP === null) Segera hadir
                @elseif ($minP === $maxP) Rp{{ number_format((int) $minP, 0, ',', '.') }}
                @else Mulai Rp{{ number_format((int) $minP, 0, ',', '.') }}
                @endif
            </p>

            @if ($variants->isEmpty())
                <p class="notice">Produk ini belum bisa dipesan. Coba lagi nanti ya.</p>
            @else
                <form method="POST" action="{{ route('cart.store') }}" class="buy" data-buy>
                    @csrf
                    <input type="hidden" name="variant_id" id="variant-id" value="{{ old('variant_id') }}">

                    @if ($showC)
                        <fieldset class="field">
                            <legend>{{ $labelC }}: <span class="sel-name" id="c-label">belum dipilih</span></legend>
                            <div class="swatches">
                                @foreach ($colors as $c)
                                    @php($thumb = $byColor[$c][0] ?? null)
                                    <button type="button" class="swatch {{ $thumb ? 'has-img' : '' }}" data-c="{{ $c }}" aria-pressed="false">
                                        @if ($thumb)<img src="{{ $thumb }}" alt="">@endif
                                        <span>{{ $c }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    @if ($showS)
                        <fieldset class="field">
                            <legend>Ukuran: <span class="sel-name" id="s-label">belum dipilih</span></legend>
                            <div class="sizes">
                                @foreach ($sizes as $s)
                                    <button type="button" class="size-btn" data-s="{{ $s }}" aria-pressed="false">{{ $s }}</button>
                                @endforeach
                            </div>
                        </fieldset>
                    @endif

                    @error('variant_id')<p class="error">{{ $message }}</p>@enderror

                    <div class="field">
                        <label for="qty">Jumlah</label>
                        <div class="stepper">
                            <button type="button" data-step="-1" aria-label="Kurangi">−</button>
                            <input type="number" id="qty" name="qty" value="1" min="1" max="{{ config('shop.max_qty') }}">
                            <button type="button" data-step="1" aria-label="Tambah">+</button>
                        </div>
                        <p class="hint" id="stock-hint"></p>
                        @error('qty')<p class="error">{{ $message }}</p>@enderror
                    </div>

                    @auth
                        <button type="submit" class="btn btn-lg btn-block" id="add-btn" @disabled(! $anyStock)>
                            {{ $anyStock ? 'Masukkan keranjang' : 'Stok habis' }}
                        </button>
                    @else
                        <a href="{{ route('customer.login') }}" class="btn btn-lg btn-block">Masuk untuk belanja</a>
                        <p class="hint center-text">Belum punya akun? <a class="text-link" href="{{ route('customer.register') }}">Daftar gratis</a>, hanya semenit.</p>
                    @endauth
                </form>
                <script type="application/json" id="product-data">{!! json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
            @endif

            <ul class="perks">
                <li>Dirajut dan dikemas dengan rapi</li>
                <li>Alamat tersimpan, belanja berikutnya lebih cepat</li>
                <li>Bingung memilih? <a href="https://wa.me/{{ \App\Support\StoreSettings::whatsapp() }}" target="_blank" rel="noopener">Tanya kami di WhatsApp</a></li>
            </ul>

            @if ($product->description)
                <div class="desc">
                    <h2>Tentang produk ini</h2>
                    @foreach (preg_split('/\n{2,}/', trim($product->description)) as $para)
                        <p>{{ $para }}</p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section class="section-tight">
            <div class="section-head"><h2>Kamu mungkin suka</h2></div>
            <div class="grid">
                @foreach ($related as $product)
                    @include('storefront.partials.product-card')
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
