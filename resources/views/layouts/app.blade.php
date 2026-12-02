<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
 
    <title>@yield('title', 'Dashboard') — Kait &amp; Khad Admin</title>
 
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
 
    @vite('resources/js/app.js')
    <style>
        .admin-nav-title.active { background: #e2efff; color: #1876f9; }
        .admin-subnav-link.active { background: #e2efff; color: #1876f9; font-weight: 600; }
        .admin-nav-title { cursor: pointer; user-select: none; }
        .admin-nav-group:not(.open) .admin-subnav { display: none; }
        .nav-chevron { transition: transform .2s; }
        .admin-nav-group.open .nav-chevron { transform: rotate(180deg); }
        .admin-sidebar-bottom { position: relative; }
        .admin-sidebar-bottom .dd { position: static; }
        .dd { position: relative; }
        .dd-panel { display: none; position: absolute; right: 0; top: calc(100% + 8px); min-width: 220px; background: #fff; border: 1px solid #e6ecf7; border-radius: 12px; box-shadow: 0 12px 32px rgba(20, 33, 61, .12); padding: 8px; z-index: 50; }
        .dd-panel.up { top: auto; bottom: calc(100% + 8px); left: 0; right: 0; }
        .dd.open > .dd-panel { display: block; }
        .dd-panel a, .dd-panel button { display: block; width: 100%; box-sizing: border-box; padding: 10px 12px; border: 0; background: none; border-radius: 8px; font: inherit; font-size: 13px; color: #14213d; text-decoration: none; cursor: pointer; text-align: left; }
        .dd-panel a:hover, .dd-panel button:hover { background: #eaf1ff; color: #2457c5; }
        .dd-head { padding: 8px 12px; font-weight: 700; font-size: 14px; border-bottom: 1px solid #eef2fa; margin-bottom: 4px; }
        .dd-note { display: block; font-size: 11px; font-weight: 400; color: #5a6682; margin-top: 2px; }
        .admin-profile, .account-more, .admin-notification { cursor: pointer; }
    </style>
</head>
 
<body class="admin-body">
 
<div class="admin-shell">
 
    <aside class="admin-sidebar">
 
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <span class="admin-brand-icon">🧶</span>
            <span>
                <strong>Kait &amp; Khad</strong>
                <small>Admin Panel</small>
            </span>
        </a>
 
        <nav class="admin-nav">
 
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⌂</span>
                <span>Dashboard</span>
            </a>
 
            <div class="admin-nav-group {{ request()->routeIs('admin.products.*', 'admin.categories.*') ? 'open' : '' }}">
                <div class="admin-nav-title {{ request()->routeIs('admin.products.*', 'admin.categories.*') ? 'active' : '' }}" role="button" tabindex="0" aria-expanded="{{ request()->routeIs('admin.products.*', 'admin.categories.*') ? 'true' : 'false' }}">
                    <span class="nav-icon">♢</span>
                    <span>Produk</span>
                    <span class="nav-chevron">⌄</span>
                </div>
 
                <div class="admin-subnav">
                    <a href="{{ route('admin.products.index') }}" class="admin-subnav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}">Semua Produk</a>
                    <a href="{{ route('admin.products.create') }}" class="admin-subnav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">Tambah Produk</a>
                    <a href="{{ route('admin.categories.index') }}" class="admin-subnav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Kategori</a>
                </div>
            </div>
 
            <a href="{{ route('admin.orders.index') }}" class="admin-nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                <span>Pesanan</span>
            </a>
 
            <a href="{{ route('admin.customers.index') }}" class="admin-nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                <span class="nav-icon">♙</span>
                <span>Pelanggan</span>
            </a>
            <a href="{{ route('admin.payments.index') }}" class="admin-nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                <span>Pembayaran</span>
            </a>
            <a href="{{ route('admin.shipments.index') }}" class="admin-nav-link {{ request()->routeIs('admin.shipments.*') ? 'active' : '' }}">
                <span class="nav-icon">⇢</span>
                <span>Pengiriman</span>
            </a>
            <a href="{{ route('admin.addresses.index') }}" class="admin-nav-link {{ request()->routeIs('admin.addresses.*') ? 'active' : '' }}">
                <span class="nav-icon">⌖</span>
                <span>Alamat</span>
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <span class="nav-icon">☆</span>
                <span>Ulasan</span>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <span class="nav-icon">▥</span>
                <span>Laporan</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <span class="nav-icon">⚙</span>
                <span>Pengaturan</span>
            </a>
 
        </nav>
 
        <div class="admin-sidebar-bottom">
            <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}</div>
            <div class="admin-account">
                <strong>{{ auth()->user()->username ?? 'Admin' }}</strong>
                <small>Pengelola toko</small>
            </div>
            <div class="dd">
                <span class="account-more" data-dd role="button" tabindex="0" aria-label="Menu akun" aria-expanded="false">•••</span>
                <div class="dd-panel up">
                    <a href="{{ route('admin.settings.index') }}">Pengaturan</a>
                    <a href="{{ route('store.home') }}" target="_blank" rel="noopener">Lihat Toko</a>
                    @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
                    @endif
                </div>
            </div>
        </div>
 
    </aside>
 
    <div class="admin-main">
 
        <header class="admin-topbar">
 
            <button
                class="admin-menu-button"
                type="button"
                aria-label="Buka atau tutup sidebar"
                onclick="document.body.classList.toggle('sidebar-collapsed')"
            >
                ☰
            </button>
 
            <form class="admin-search" action="#" role="search">
                <span class="search-symbol">⌕</span>
                <input
                    type="search"
                    name="q"
                    placeholder="Cari produk, pesanan, pelanggan..."
                    aria-label="Cari produk, pesanan, pelanggan"
                >
            </form>
 
            <div class="admin-topbar-right">
 
                <div class="dd">
                    <button type="button" class="admin-notification" data-dd aria-label="Notifikasi" aria-expanded="false">
                        ♧
                        @if (! empty($navNotifs))<span></span>@endif
                    </button>
                    <div class="dd-panel" style="min-width:300px">
                        <div class="dd-head">Notifikasi</div>
                        @forelse ($navNotifs ?? [] as $n)
                            <a href="{{ $n['url'] }}">{{ $n['text'] }}<small class="dd-note">{{ $n['note'] }}</small></a>
                        @empty
                            <div class="dd-note" style="padding:10px 12px">Tidak ada notifikasi baru.</div>
                        @endforelse
                        <button type="button" data-read-all>Tandai semua dibaca</button>
                    </div>
                </div>
 
                <div class="dd">
                    <div class="admin-profile" data-dd role="button" tabindex="0" aria-expanded="false">
                        <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}</div>
                        <span>{{ auth()->user()->username ?? 'Admin' }}</span>
                        <span class="account-more">⌄</span>
                    </div>
                    <div class="dd-panel">
                        <div class="dd-head">{{ auth()->user()->username ?? 'Admin' }}<small class="dd-note">Pengelola toko</small></div>
                        <a href="{{ route('admin.settings.index') }}">Pengaturan</a>
                        <a href="{{ route('store.home') }}" target="_blank" rel="noopener">Lihat Toko</a>
                        @if (Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar</button></form>
                    @endif
                    </div>
                </div>
 
            </div>
        </header>
 
        <main class="admin-content">
            @yield('content')
        </main>
 
        <footer class="admin-footer">
            <span>Kait &amp; Khad · Admin Panel</span>
            <span>Pengelolaan toko</span>
        </footer>
 
    </div>
 
</div>
 
<script>
    document.querySelectorAll('.admin-nav-title').forEach(function (title) {
        var group = title.closest('.admin-nav-group');
        var toggle = function () {
            group.classList.toggle('open');
            title.setAttribute('aria-expanded', group.classList.contains('open'));
        };
        title.addEventListener('click', toggle);
        title.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
        });
    });
 
    document.querySelectorAll('[data-dd]').forEach(function (trigger) {
        var dd = trigger.closest('.dd');
        var toggle = function () {
            var willOpen = !dd.classList.contains('open');
            document.querySelectorAll('.dd.open').forEach(function (o) { o.classList.remove('open'); });
            dd.classList.toggle('open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen);
        };
        trigger.addEventListener('click', function (e) { e.stopPropagation(); toggle(); });
        trigger.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
        });
    });
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.dd')) document.querySelectorAll('.dd.open').forEach(function (o) { o.classList.remove('open'); });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') document.querySelectorAll('.dd.open').forEach(function (o) { o.classList.remove('open'); });
    });
    document.querySelectorAll('[data-read-all]').forEach(function (b) {
        b.addEventListener('click', function () {
            var dot = document.querySelector('.admin-notification span');
            if (dot) dot.style.display = 'none';
        });
    });
</script>
 
</body>
</html>