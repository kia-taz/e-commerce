@php($img = \App\Support\Store::mainImage($product))
<article class="card">
    <a href="{{ route('store.product', $product->slug) }}" class="card-media tone-{{ $product->id % 5 }}" aria-label="Lihat {{ $product->name }}">
        @if ($img)
            <img src="{{ \App\Support\Store::imageUrl($img) }}" alt="{{ $img->alt_text ?: $product->name }}" loading="lazy">
        @else
            @include('storefront.partials.placeholder')
        @endif
        @if (! \App\Support\Store::inStock($product))
            <span class="badge badge-muted">Stok habis</span>
        @elseif ($product->is_featured)
            <span class="badge">Favorit</span>
        @endif
    </a>
    <div class="card-body">
        <span class="card-cat">{{ $product->category?->name }}</span>
        <h3 class="card-title"><a href="{{ route('store.product', $product->slug) }}">{{ $product->name }}</a></h3>
        <p class="card-price">
            @if (\App\Support\Store::lowestPrice($product) !== null)
                @if (\App\Support\Store::hasMultiplePrices($product))<small>mulai</small>@endif
                Rp{{ number_format((int) (\App\Support\Store::lowestPrice($product)), 0, ',', '.') }}
            @else
                Segera hadir
            @endif
        </p>
    </div>
</article>
