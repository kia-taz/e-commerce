@extends('layouts.store')

@section('title', 'Kait & Khad — Toko Crochet Handmade')

@section('content')
@php($T = fn ($k) => \App\Support\Site::text($k))

{{-- HERO --}}
<section class="hero">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <span class="eyebrow">{{ $T('hero_badge') }}</span>
            <h1>{{ $T('hero_title_start') }} <em>{{ $T('hero_title_hl') }}</em>{{ $T('hero_title_end') }}</h1>
            <p>{{ $T('hero_sub') }}</p>
            <div class="btn-row">
                <a href="{{ \App\Support\Site::link('hero_btn1_url') }}" class="btn">{{ $T('hero_btn1_text') }}</a>
                @if (\App\Support\Site::on('hero_btn2_on') && $T('hero_btn2_text') !== '')
                    <a href="{{ \App\Support\Site::link('hero_btn2_url') }}" class="btn btn-soft">{{ $T('hero_btn2_text') }}</a>
                @endif
            </div>
        </div>
        <div class="hero-art">
            <img src="{{ \App\Support\Site::heroUrl() }}" alt="{{ $T('hero_title_start') }} {{ $T('hero_title_hl') }}">
        </div>
    </div>
</section>

{{-- 3 KARTU --}}
<section class="section">
    <div class="wrap">
        <div class="section-head">
            <h2>{{ $T('paths_title') }}</h2>
            <p>{{ $T('paths_sub') }}</p>
        </div>
        <div class="paths">
            @foreach ([1, 2, 3] as $i)
                <a href="{{ \App\Support\Site::link('path'.$i.'_url') }}" class="path tone-{{ $i - 1 }}">
                    <span class="path-num">{{ $i }}</span>
                    <h3>{{ $T('path'.$i.'_title') }}</h3>
                    <p>{{ $T('path'.$i.'_desc') }}</p>
                    <span class="path-go">{{ $T('path'.$i.'_cta') }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- KATEGORI --}}
<section class="section section-tint">
    <div class="wrap">
        <div class="section-head"><h2>{{ $T('cats_title') }}</h2></div>
        <div class="cat-grid">
            @foreach ($categories as $cat)
                <a href="{{ route('store.products', ['kategori' => $cat->slug]) }}" class="cat tone-{{ $loop->index % 5 }}">
                    <strong>{{ $cat->name }}</strong>
                    <span>{{ $cat->products_count }} produk</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- PRODUK --}}
<section class="section">
    <div class="wrap">
        <div class="section-head section-head-row">
            <div>
                <h2>{{ $T('featured_title') }}</h2>
                <p>{{ $T('featured_sub') }}</p>
            </div>
            <a href="{{ route('store.products') }}" class="text-link">{{ $T('featured_link') }}</a>
        </div>
        <div class="grid">
            @forelse ($products as $product)
                @include('storefront.partials.product-card')
            @empty
                <p class="empty">Produk sedang disiapkan. Mampir lagi nanti ya!</p>
            @endforelse
        </div>
    </div>
</section>

{{-- CARA BELANJA --}}
<section class="section section-tint" id="cara-belanja">
    <div class="wrap">
        <div class="section-head">
            <h2>{{ $T('how_title') }}</h2>
            <p>{{ $T('how_sub') }}</p>
        </div>
        <ol class="how">
            @foreach ([1, 2, 3, 4] as $i)
                <li><span>{{ $i }}</span><h3>{{ $T('how'.$i.'_title') }}</h3><p>{{ $T('how'.$i.'_desc') }}</p></li>
            @endforeach
        </ol>
    </div>
</section>

{{-- CERITA --}}
<section class="section">
    <div class="wrap story">
        <h2>{{ $T('story_title') }}</h2>
        <p>{{ \App\Support\Site::storyText() }}</p>
        <a class="btn btn-soft" href="https://wa.me/{{ \App\Support\StoreSettings::whatsapp() }}" target="_blank" rel="noopener">{{ $T('story_btn') }}</a>
    </div>
</section>

@endsection
