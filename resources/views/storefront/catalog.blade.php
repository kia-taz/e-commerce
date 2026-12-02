@extends('layouts.store')

@section('title', ($activeChild?->name ?? $activeGroup?->name ?? 'Semua Produk').' — Kait & Khad')

@section('content')
<div class="wrap page">
    <div class="page-head">
        <h1>{{ $activeChild?->name ?? $activeGroup?->name ?? 'Semua Produk' }}</h1>
        <p>{{ $activeChild?->description ?? $activeGroup?->description ?? 'Temukan alat, benang, dan karya crochet favoritmu.' }}</p>
    </div>

    {{-- Pilih kelompok: Semua / Alat & Bahan / Karya Jadi --}}
    <div class="pills" aria-label="Kelompok produk">
        <a href="{{ route('store.products', array_filter(['q' => $search, 'urut' => $sort !== 'terbaru' ? $sort : null])) }}" class="pill {{ ! $activeGroup ? 'is-active' : '' }}">Semua</a>
        @foreach ($groups as $group)
            <a href="{{ route('store.products', array_filter(['kategori' => $group->slug, 'q' => $search, 'urut' => $sort !== 'terbaru' ? $sort : null])) }}" class="pill {{ $activeGroup?->id === $group->id ? 'is-active' : '' }}">{{ $group->name }}</a>
        @endforeach
    </div>

    {{-- Sub kategori muncul setelah kelompok dipilih --}}
    @if ($activeGroup && $activeGroup->children->isNotEmpty())
        <div class="pills pills-sub" aria-label="Kategori">
            <a href="{{ route('store.products', array_filter(['kategori' => $activeGroup->slug, 'q' => $search])) }}" class="pill pill-sm {{ ! $activeChild ? 'is-active' : '' }}">Semua {{ $activeGroup->name }}</a>
            @foreach ($activeGroup->children as $child)
                <a href="{{ route('store.products', array_filter(['kategori' => $child->slug, 'q' => $search])) }}" class="pill pill-sm {{ $activeChild?->id === $child->id ? 'is-active' : '' }}">{{ $child->name }}</a>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('store.products') }}" class="toolbar">
        @if (request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
        <label class="search">
            <span class="sr-only">Cari produk</span>
            <!-- <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg> -->
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari hakpen, benang, cardigan…">
        </label>
        <label class="sort">
            <span class="sr-only">Urutkan</span>
            <select name="urut" data-autosubmit>
                <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
                <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option>
            </select>
        </label>
        <button class="btn btn-sm" type="submit">Cari</button>
    </form>

    <p class="result-count">{{ $products->count() }} produk ditemukan @if ($search !== '') untuk “{{ $search }}” @endif</p>

    <div class="grid">
        @forelse ($products as $product)
            @include('storefront.partials.product-card')
        @empty
            <div class="empty empty-box">
                <h2>Belum ada yang cocok</h2>
                <p>Coba kata kunci lain, atau lihat semua produk.</p>
                <a href="{{ route('store.products') }}" class="btn btn-sm">Lihat semua produk</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
