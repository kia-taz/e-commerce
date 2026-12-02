{{-- Tab menu halaman akun. $active = account | addresses | orders --}}
<nav class="pills pills-account" aria-label="Menu akun">
    <a href="{{ route('account') }}" class="pill {{ $active === 'account' ? 'is-active' : '' }}">Profil</a>
    <a href="{{ route('addresses.index') }}" class="pill {{ $active === 'addresses' ? 'is-active' : '' }}">Alamat</a>
    <a href="{{ route('orders.index') }}" class="pill {{ $active === 'orders' ? 'is-active' : '' }}">Pesanan</a>
</nav>
