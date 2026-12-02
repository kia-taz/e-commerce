@extends('layouts.app')
@section('title', 'Semua Produk')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Semua Produk</h1><p class="sub2">Kelola seluruh produk di toko kamu.</p></div><a class="btn" href="{{ route('admin.products.create') }}" style="text-decoration:none">+ Tambah Produk</a></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="box" label="Total Produk" :value="$counts->sum()"/>
        <x-stat icon="box" label="Produk Aktif" :value="$counts['active'] ?? 0"/>
        <x-stat icon="file" label="Produk Draft" :value="$counts['draft'] ?? 0"/>
        <x-stat icon="arch" label="Produk Arsip" :value="$counts['archived'] ?? 0"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari nama produk atau SKU...', 'selects' => [
            'category_id' => ['label' => 'Semua Kategori', 'options' => $categories->pluck('name', 'id')],
            'status' => ['label' => 'Semua Status', 'options' => ['active' => 'Aktif', 'draft' => 'Draft', 'archived' => 'Arsip']],
        ]])
        <div class="tw"><table>
            <tr><th>Nama Produk</th><th>Kategori</th><th>Harga Mulai</th><th>Stok (Total)</th><th>Status</th><th>Aksi</th></tr>
            @forelse ($products as $p)
                <tr>
                    <td><div class="pc"><x-thumb :path="$p->images->first()?->image_path"/><div>{{ $p->name }}<small>SKU: {{ $p->variants->first()->sku ?? '-' }}@if ($p->variants->count() > 1) &middot; {{ $p->variants->count() }} varian @endif</small></div></div></td>
                    <td>{{ $p->category->name ?? '-' }}</td>
                    <td>{{ $p->variants_min_price !== null ? \App\Support\Fmt::rp($p->variants_min_price) : '-' }}</td>
                    <td>{{ $p->variants_sum_stock ?? 0 }}</td>
                    <td><x-badge type="product" :value="$p->status"/></td>
                    <td>
                        <a class="lk" href="{{ route('admin.products.edit', $p) }}">Edit</a>
                        @if ($p->status !== 'archived')
                            &middot; <form class="inl" method="post" action="{{ route('admin.products.archive', $p) }}" onsubmit="return confirm('Arsipkan produk ini?')">@csrf @method('PATCH')<button class="lk">Arsip</button></form>
                        @endif
                        &middot; <form class="inl" method="post" action="{{ route('admin.products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini beserta varian dan fotonya? Tindakan ini tidak bisa dibatalkan.')">@csrf @method('DELETE')<button class="lk dg">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada produk. <a class="lk" href="{{ route('admin.products.create') }}">Tambah produk pertama</a>.</td></tr>
            @endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $products])
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Kategori Produk</h3><a href="{{ route('admin.categories.index') }}">Kelola</a></div>
        @forelse ($categories as $c)<div class="li"><x-icon name="folder" color="#3a4660"/>{{ $c->name }}<em>{{ $c->products_count }}</em></div>@empty<p class="sub2">Belum ada kategori.</p>@endforelse
    </div>
    @include('admin.partials.tip', ['text' => 'Gunakan filter kategori dan status untuk menemukan produk dengan cepat. Produk berstatus Draft atau Arsip tidak tampil di toko.'])
</div></div>
</div>
@endsection
