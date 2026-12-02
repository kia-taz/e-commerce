@php
    $cartCount = app(\App\Services\UserCart::class)->count();
    $storeName = \App\Support\StoreSettings::name();
    $logoUrl = \App\Support\Site::logoUrl();
    $brandHtml = str_replace('&amp;', '<em>&amp;</em>', e($storeName));
    $waNumber = \App\Support\StoreSettings::whatsapp();
    $freeMin = \App\Support\StoreSettings::freeShippingMin();
    $contact = array_filter([
        \App\Support\StoreSettings::address(),
        \App\Support\StoreSettings::phone() ? 'Telp: '.\App\Support\StoreSettings::phone() : null,
        \App\Support\StoreSettings::email(),
    ]);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ str_replace('Kait & Khad', $storeName, $__env->yieldContent('title', $storeName.' — Toko Crochet Handmade')) }}</title>
    <meta name="description" content="@yield('description', 'Alat crochet, benang, dan karya rajut handmade. Cocok untuk pemula, mudah dipesan.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Fraunces:opsz,wght@9..144,500;9..144,600&display=swap" rel="stylesheet">

    @vite(['resources/css/store.css', 'resources/js/store.js'])
</head>
<body>
<a class="skip-link" href="#main">Lewati ke konten</a>

@php($announce = \App\Support\Site::announceText())
@php($announceLink = \App\Support\Site::on('announce_link_on') ? \App\Support\Site::text('announce_link_text') : '')
@if (\App\Support\Site::on('announce_on') && ($announce !== '' || $announceLink !== ''))
<div class="topbar">
    {{ $announce }}@if ($announce !== '' && $announceLink !== '') · @endif
    @if ($announceLink !== '')<a href="{{ \App\Support\Site::link('announce_link_url') }}">{{ $announceLink }}</a>@endif
</div>
@endif

<header class="site-header">
    <div class="wrap header-row">
        <a href="{{ route('store.home') }}" class="brand" aria-label="{{ $storeName }}, ke beranda">
            @if ($logoUrl)<img class="brand-logo" src="{{ $logoUrl }}" alt="">@else<svg class="brand-mark" viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="12.5"/><path d="M5 12c7 3 15 3 22 0M4.5 18c8 3.5 15 3.5 23 0M10 5c1 8 1 14 0 22M20 4.5c-1 8-1 15 0 23"/></svg>@endif
            <span>{!! $brandHtml !!}</span>
        </a>

        <nav class="main-nav" id="main-nav" aria-label="Menu utama">
            <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'is-active' : '' }}">Beranda</a>
            <a href="{{ route('store.products') }}" class="{{ request()->routeIs('store.products') && ! request('kategori') ? 'is-active' : '' }}">Semua Produk</a>
            <a href="{{ route('store.products', ['kategori' => 'bahan-alat']) }}" class="{{ request('kategori') === 'bahan-alat' ? 'is-active' : '' }}">Alat &amp; Bahan</a>
            <a href="{{ route('store.products', ['kategori' => 'karya-jadi']) }}" class="{{ request('kategori') === 'karya-jadi' ? 'is-active' : '' }}">Karya Jadi</a>
        </nav>

        <div class="header-actions">
            <a href="{{ route('cart.index') }}" class="cart-link" aria-label="Keranjang, {{ $cartCount }} barang">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.3 11.2a2 2 0 0 0 2 1.6h8.3a2 2 0 0 0 1.9-1.4L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                <span class="cart-text">Keranjang</span>
                @if ($cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif
            </a>
            @auth
                <details class="user-menu">
                    <summary aria-label="Menu akun"><span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->username, 0, 1)) }}</span><span class="user-name">{{ \Illuminate\Support\Str::limit(auth()->user()->username, 14) }}</span></summary>
                    <div class="user-pop">
                        <a href="{{ route('account') }}">Profil saya</a>
                        <a href="{{ route('orders.index') }}">Pesanan saya</a>
                        <a href="{{ route('addresses.index') }}">Alamat saya</a>
                        @if (auth()->user()->role === 'admin')<a href="{{ route('admin.dashboard') }}">Ke halaman admin</a>@endif
                        <form method="POST" action="{{ route('customer.logout') }}">@csrf<button type="submit">Keluar</button></form>
                    </div>
                </details>
            @else
                <a href="{{ route('customer.login') }}" class="btn btn-sm btn-soft auth-link">Masuk</a>
                <a href="{{ route('customer.register') }}" class="btn btn-sm auth-link auth-register">Daftar</a>
            @endauth
            <button type="button" class="menu-toggle" aria-label="Buka menu" aria-controls="main-nav" aria-expanded="false" data-menu-toggle>
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</header>

@if (session('cart_added'))
    <div class="toast" role="status" data-toast>
        <span>✓ {{ session('cart_added') }}</span>
        <a href="{{ route('cart.index') }}" class="toast-link">Lihat keranjang</a>
        <button type="button" class="toast-close" aria-label="Tutup" data-toast-close>×</button>
    </div>
@endif

<main id="main">
    @if (session('status'))
        <div class="wrap"><p class="notice">{{ session('status') }}</p></div>
    @endif
    @yield('content')
</main>

<footer class="footer">
    <div class="wrap footer-grid">
        <div>
            <a href="{{ route('store.home') }}" class="brand">
                @if ($logoUrl)<img class="brand-logo" src="{{ $logoUrl }}" alt="">@else<svg class="brand-mark" viewBox="0 0 32 32" aria-hidden="true"><circle cx="16" cy="16" r="12.5"/><path d="M5 12c7 3 15 3 22 0M4.5 18c8 3.5 15 3.5 23 0M10 5c1 8 1 14 0 22M20 4.5c-1 8-1 15 0 23"/></svg>@endif
                <span>{!! $brandHtml !!}</span>
            </a>
            <p class="footer-text">{{ \App\Support\Site::text('footer_tagline') }}</p>
            @if ($contact)<p class="footer-text">@foreach ($contact as $line){{ $line }}@if (! $loop->last)<br>@endif @endforeach</p>@endif
        </div>
        <div>
            <h3>Belanja</h3>
            <a href="{{ route('store.products') }}">Semua produk</a>
            <a href="{{ route('store.products', ['kategori' => 'bahan-alat']) }}">Alat &amp; bahan</a>
            <a href="{{ route('store.products', ['kategori' => 'karya-jadi']) }}">Karya jadi</a>
        </div>
        <div>
            <h3>Bantuan</h3>
            <a href="{{ route('store.home') }}#cara-belanja">Cara belanja</a>
            <a href="{{ route('orders.index') }}">Pesanan saya</a>
            <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
    </div>
    <div class="wrap footer-bottom">
        <span>&copy; {{ date('Y') }} {{ $storeName }}</span>
        <span>{{ \App\Support\Site::text('footer_credit') }}</span>
    </div>
</footer>
</body>
</html>
