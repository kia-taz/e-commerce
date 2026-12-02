@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Kategori</h1><p class="sub2">Atur kategori dan sub-kategori produk toko kamu.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="folder" label="Total Kategori" :value="$total"/>
        <x-stat icon="folder" label="Aktif" :value="$active"/>
        <x-stat icon="folder" label="Sub-kategori" :value="$subs"/>
        <x-stat icon="folder" label="Nonaktif" :value="$total - $active"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari kategori...', 'selects' => [
            'parent_id' => ['label' => 'Semua Induk', 'options' => $parents->pluck('name', 'id')],
            'status' => ['label' => 'Semua Status', 'options' => ['active' => 'Aktif', 'inactive' => 'Nonaktif']],
        ]])
        <div class="tw"><table>
            <tr><th>Nama</th><th>Slug</th><th>Induk</th><th>Produk</th><th>Urutan</th><th>Aktif</th><th>Aksi</th></tr>
            @forelse ($categories as $c)
                <tr>
                    <td>{{ $c->name }}</td><td>{{ $c->slug }}</td><td>{{ $c->parent->name ?? '-' }}</td><td>{{ $c->products_count }}</td><td>{{ $c->sort_order }}</td>
                    <td><span class="t {{ $c->is_active ? 'ok' : 'wn' }}">{{ $c->is_active ? 'Ya' : 'Tidak' }}</span></td>
                    <td>
                        <a class="lk" href="{{ route('admin.categories.index', ['edit' => $c->id]) }}">Edit</a> &middot;
                        <form class="inl" method="post" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="lk dg">Hapus</button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7">Belum ada kategori. Tambahkan lewat formulir di sebelah kanan.</td></tr>
            @endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $categories])
    </div>
</div>
<div>
    <form class="c" method="post" action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}">
        @csrf @if ($editing) @method('PUT') @endif
        <div class="ch"><h3>{{ $editing ? 'Edit Kategori' : 'Tambah Kategori' }}</h3></div>
        <label for="name">Nama</label><input id="name" name="name" value="{{ old('name', $editing->name ?? '') }}" required>
        <label for="slug">Slug (opsional)</label><input id="slug" name="slug" value="{{ old('slug', $editing->slug ?? '') }}">
        <label for="parent_id">Induk</label>
        <select id="parent_id" name="parent_id"><option value="">- Tidak ada -</option>@foreach ($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id', $editing->parent_id ?? '') == $p->id)>{{ $p->name }}</option>@endforeach</select>
        <label for="sort_order">Urutan</label><input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $editing->sort_order ?? 0) }}">
        <label for="description">Deskripsi</label><textarea id="description" name="description" rows="2">{{ old('description', $editing->description ?? '') }}</textarea>
        <label style="display:block"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $editing->is_active ?? true)) style="width:auto;margin:0 6px 0 0">Aktif</label>
        <p style="margin:14px 0 0"><button class="btn">{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}</button> @if ($editing)<a class="btn o" href="{{ route('admin.categories.index') }}" style="text-decoration:none">Batal</a>@endif</p>
    </form>
    <div class="c"><div class="ch"><h3>Produk Terbaru</h3></div>
        @forelse ($latest as $p)<div class="li"><x-thumb :path="$p->images->first()?->image_path" :size="44"/><div>{{ $p->name }}<br><span style="color:#5a6682;font-size:12px">{{ \App\Support\Fmt::rp($p->variants_min_price) }}</span></div></div>@empty<p class="sub2">Belum ada produk.</p>@endforelse
    </div>
    @include('admin.partials.tip', ['text' => 'Toko hanya menampilkan sub-kategori sebagai filter. Buat kategori induk (misalnya Fashion Rajut) lalu sub-kategorinya.'])
</div></div>
</div>
@endsection
