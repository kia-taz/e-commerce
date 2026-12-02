@extends('layouts.app')
@section('title', 'Produk')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
@php
    $editing = (bool) $product;
    $rows = old('variants', $product
        ? $product->variants->map(fn ($v) => ['id' => $v->id, 'sku' => $v->sku, 'variant_name' => $v->variant_name, 'size' => $v->size, 'color' => $v->color, 'price' => $v->price, 'stock' => $v->stock, 'weight_gram' => $v->weight_gram, 'is_active' => $v->is_active])->all()
        : [['sku' => '', 'variant_name' => 'Standar', 'price' => '', 'stock' => 0, 'weight_gram' => 0, 'is_active' => 1]]);
@endphp
<form method="post" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf @if ($editing) @method('PUT') @endif
    <div class="hd"><div><h1>{{ $editing ? 'Edit Produk' : 'Tambah Produk' }}</h1><p class="sub2">{{ $editing ? 'Ubah informasi, varian, dan gambar produk.' : 'Isi informasi produk, varian, dan gambar dengan lengkap.' }}</p></div>
        <div><a class="btn o" href="{{ route('admin.products.index') }}" style="text-decoration:none">Batal</a> <button class="btn">{{ $editing ? 'Simpan Perubahan' : 'Simpan Produk' }}</button></div></div>
    @if ($categories->isEmpty())
        <div class="kp-flash er">Belum ada kategori aktif. <a class="lk" href="{{ route('admin.categories.index') }}">Buat kategori dulu</a>, baru tambahkan produk.</div>
    @endif
    <div class="cols"><div>
        <div class="c"><div class="ch"><h3>Informasi Produk</h3></div>
            <label for="name">Nama Produk</label><input id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required>
            <label for="slug">Slug (opsional, otomatis dari nama)</label><input id="slug" name="slug" value="{{ old('slug', $product->slug ?? '') }}">
            <label for="category_id">Kategori</label>
            <select id="category_id" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>{{ ($c->parent ? $c->parent->name . ' › ' : '') . $c->name }}</option>@endforeach
            </select>
            <label for="description">Deskripsi</label><textarea id="description" name="description" rows="4">{{ old('description', $product->description ?? '') }}</textarea>
        </div>
        <div class="c"><div class="ch"><h3>Varian Produk</h3><button type="button" class="btn o" id="add-variant">+ Tambah Varian</button></div>
            <details id="variant-generator" style="margin:0 0 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px" @if (count($rows) <= 1) open @endif>
                <summary style="cursor:pointer;font-weight:700">Buat varian otomatis (banyak warna &times; banyak ukuran)</summary>
                <p class="sub2" style="margin:8px 0">Tulis semua warna dan semua ukuran, pisahkan dengan koma. Semua kombinasi dibuat sekaligus di tabel di bawah (stok dan harga masih bisa diubah per baris). Kombinasi yang sudah ada dilewati.</p>
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px">
                    <div><label for="gen-colors">Warna</label><input id="gen-colors" placeholder="Nila, Coffe, Broken White"></div>
                    <div><label for="gen-sizes">Ukuran</label><input id="gen-sizes" placeholder="M, L, XL"></div>
                    <div><label for="gen-price">Harga (Rp)</label><input id="gen-price" type="number" min="0"></div>
                    <div><label for="gen-stock">Stok tiap varian</label><input id="gen-stock" type="number" min="0" value="10"></div>
                    <div><label for="gen-weight">Berat (g)</label><input id="gen-weight" type="number" min="0" value="0"></div>
                    <div><label for="gen-sku">Awalan SKU</label><input id="gen-sku" placeholder="OTR"></div>
                </div>
                <div style="margin-top:10px"><button type="button" class="btn" id="gen-run">Buat semua kombinasi</button> <span id="gen-msg" class="sub2" style="margin-left:8px"></span></div>
            </details>
            <div class="tw"><table id="variants">
                <tr><th>SKU</th><th>Varian</th><th>Ukuran</th><th>Warna</th><th>Harga (Rp)</th><th>Stok</th><th>Berat (g)</th><th>Aktif</th><th></th></tr>
                @foreach ($rows as $i => $v)
                    @include('admin.products._variant_row', ['i' => $i, 'v' => $v])
                @endforeach
            </table></div>
        </div>
    </div>
    <div>
        <div class="c"><div class="ch"><h3>Status</h3></div>
            <label for="status">Status</label>
            <select id="status" name="status">@foreach (['draft' => 'Draft', 'active' => 'Aktif', 'archived' => 'Arsip'] as $k => $l)<option value="{{ $k }}" @selected(old('status', $product->status ?? 'draft') === $k)>{{ $l }}</option>@endforeach</select>
            <label style="display:block"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false)) style="width:auto;margin:0 6px 0 0">Produk unggulan</label>
        </div>
        <div class="c"><div class="ch"><h3>Gambar Produk</h3></div>
            @php
                $colorOptions = collect($editing ? $product->variants->pluck('color')->all() : [])
                    ->merge(collect(old('variants', []))->pluck('color'))
                    ->merge($editing ? $product->images->pluck('color')->all() : [])
                    ->map(fn ($c) => trim((string) $c))->filter()->unique()->values();
            @endphp
            @if ($editing && $product->images->isNotEmpty())
                @foreach ($product->images as $img)
                    @php($cur = old('image_color.'.$img->id, $img->color ?? ''))
                    <div class="li" style="align-items:flex-start;flex-wrap:wrap;gap:10px">
                        <x-thumb :path="$img->image_path" :size="56"/>
                        <div style="flex:1;min-width:130px">
                            <select class="color-select" name="image_color[{{ $img->id }}]" data-selected="{{ $cur }}" style="margin:0 0 6px;width:100%">
                                <option value="">Pilih warna</option>
                                @foreach ($colorOptions as $c)<option value="{{ $c }}" @selected($cur === $c)>{{ $c }}</option>@endforeach
                            </select>
                            <div style="display:flex;gap:16px;flex-wrap:wrap">
                                <label style="font-weight:400;margin:0"><input type="radio" name="primary_image" value="{{ $img->id }}" @checked($img->is_primary) style="width:auto;margin:0 6px 0 0">Utama</label>
                                <label style="font-weight:400;margin:0;color:#c62828"><input type="checkbox" name="delete_images[]" value="{{ $img->id }}" style="width:auto;margin:0 6px 0 0">Hapus</label>
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

            <label style="margin-top:14px;display:block">{{ $editing ? 'Tambah foto baru' : 'Unggah foto' }}</label>
            <div id="photo-groups">
                @include('admin.products._photo_group', ['i' => 0, 'colorOptions' => $colorOptions, 'removable' => false])
            </div>
            <button type="button" class="btn" id="add-photo-group" style="background:#eef2f7;color:#334155">+ Tambah foto untuk warna lain</button>
            <p class="sub2" style="font-size:12px;margin-top:8px">Pilih warna lalu pilih satu atau banyak file sekaligus. "Pilih warna" dibiarkan kosong = foto utama (tampil di daftar produk). Foto berwarna tampil saat pelanggan memilih warna itu. Daftar warna mengikuti kolom Warna di varian. Maksimal 4 MB per foto.</p>
        </div>
        @include('admin.partials.tip', ['text' => 'Setiap produk minimal punya satu varian. Harga dan stok disimpan per varian, dan SKU harus unik.'])
    </div></div>
</form>
<template id="photo-group-template">@include('admin.products._photo_group', ['i' => '__G__', 'colorOptions' => $colorOptions, 'removable' => true])</template>
<template id="variant-template">@include('admin.products._variant_row', ['i' => '__I__', 'v' => ['is_active' => 1, 'stock' => 0, 'weight_gram' => 0]])</template>
<script>
(function () {
    var table = document.getElementById('variants'), next = {{ count($rows) }};
    document.getElementById('add-variant').addEventListener('click', function () {
        var html = document.getElementById('variant-template').innerHTML.replace(/__I__/g, next++);
        table.insertAdjacentHTML('beforeend', html);
    });
    table.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-remove]'); if (!btn) return;
        var row = btn.closest('tr'), del = row.querySelector('[data-delete]');
        if (del && !del.disabled) { del.value = del.value ? '' : '1'; row.style.opacity = del.value ? '.4' : '1'; btn.textContent = del.value ? 'Batal' : 'Hapus'; refreshColors(); }
        else { row.remove(); refreshColors(); }
    });

    // Dropdown "Pilih warna" selalu mengikuti kolom Warna di baris varian
    function variantColors() {
        var out = [], seen = {};
        document.querySelectorAll('#variants tr').forEach(function (tr) {
            var del = tr.querySelector('[data-delete]'); if (del && del.value) return;
            var inp = tr.querySelector('[name$="[color]"]'); if (!inp) return;
            var v = inp.value.trim(), k = v.toLowerCase();
            if (v && !seen[k]) { seen[k] = 1; out.push(v); }
        });
        return out;
    }
    function refreshColors() {
        var colors = variantColors();
        document.querySelectorAll('select.color-select').forEach(function (sel) {
            var cur = sel.value || sel.getAttribute('data-selected') || '';
            var list = colors.slice();
            if (cur && !list.some(function (c) { return c.toLowerCase() === cur.toLowerCase(); })) list.push(cur);
            sel.innerHTML = '';
            [''].concat(list).forEach(function (c) {
                var o = document.createElement('option'); o.value = c; o.textContent = c || 'Pilih warna'; sel.appendChild(o);
            });
            sel.value = cur;
        });
    }
    document.addEventListener('input', function (e) {
        if (e.target.matches && e.target.matches('#variants [name$="[color]"]')) refreshColors();
    });

    // Buat varian otomatis: semua kombinasi warna x ukuran
    function norm(x) { return (x || '').replace(/\s+/g, ' ').trim(); }
    function parseList(x) {
        var out = [], seen = {};
        (x || '').split(/[,;\n]+/).forEach(function (p) { p = norm(p); var k = p.toLowerCase(); if (p && !seen[k]) { seen[k] = 1; out.push(p); } });
        return out;
    }
    function code(x, n) { return (x || '').replace(/[^A-Za-z0-9]/g, '').toUpperCase().slice(0, n); }
    function val(id) { return document.getElementById(id).value; }
    function field(tr, name) { return tr.querySelector('[name$="[' + name + ']"]'); }
    // Enter di kolom generator = buat varian (bukan mengirim form)
    document.getElementById('variant-generator').addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); document.getElementById('gen-run').click(); }
    });
    document.getElementById('gen-run').addEventListener('click', function () {
        var msg = document.getElementById('gen-msg');
        var colors = parseList(val('gen-colors')), sizes = parseList(val('gen-sizes'));
        if (!colors.length && !sizes.length) { msg.textContent = 'Isi minimal satu warna atau satu ukuran.'; return; }
        if (val('gen-price') === '') { msg.textContent = 'Isi harga dulu.'; return; }

        // buang baris kosong bawaan form baru
        table.querySelectorAll('tr').forEach(function (tr) {
            if (tr.querySelector('th') || field(tr, 'id')) return;
            var empty = ['sku', 'size', 'color'].every(function (n) { var i = field(tr, n); return !i || !i.value.trim(); });
            var nm = field(tr, 'variant_name'), pr = field(tr, 'price');
            if (empty && nm && (!nm.value.trim() || nm.value.trim() === 'Standar') && pr && !pr.value) tr.remove();
        });

        var exists = {}, skus = {};
        table.querySelectorAll('tr').forEach(function (tr) {
            if (tr.querySelector('th')) return;
            var del = tr.querySelector('[data-delete]'); if (del && del.value) return;
            var c = field(tr, 'color'), s = field(tr, 'size'), k = field(tr, 'sku');
            exists[(c ? c.value : '').trim().toLowerCase() + '|' + (s ? s.value : '').trim().toLowerCase()] = 1;
            if (k && k.value) skus[k.value.toLowerCase()] = 1;
        });

        var prefix = code(val('gen-sku'), 8) || code(document.getElementById('name').value, 4) || 'SKU';
        var made = 0, skipped = 0;
        (colors.length ? colors : ['']).forEach(function (c) {
            (sizes.length ? sizes : ['']).forEach(function (s) {
                if (exists[c.toLowerCase() + '|' + s.toLowerCase()]) { skipped++; return; }
                table.insertAdjacentHTML('beforeend', document.getElementById('variant-template').innerHTML.replace(/__I__/g, next++));
                var all = table.querySelectorAll('tr'), tr = all[all.length - 1];
                var sku = [prefix, code(c, 3), code(s, 4)].filter(Boolean).join('-'), n = 2, base = sku;
                while (skus[sku.toLowerCase()]) sku = base + '-' + n++;
                skus[sku.toLowerCase()] = 1;
                field(tr, 'sku').value = sku;
                field(tr, 'variant_name').value = [c, s].filter(Boolean).join(' / ');
                field(tr, 'size').value = s;
                field(tr, 'color').value = c;
                field(tr, 'price').value = val('gen-price');
                field(tr, 'stock').value = val('gen-stock') || 0;
                field(tr, 'weight_gram').value = val('gen-weight') || 0;
                made++;
            });
        });
        refreshColors();
        msg.textContent = made + ' varian dibuat' + (skipped ? ', ' + skipped + ' sudah ada (dilewati).' : '.') + ' Cek tabel di bawah lalu Simpan.';
    });

    // Unggah foto: boleh menambah kelompok (warna + file) sebanyak yang dibutuhkan
    var groups = document.getElementById('photo-groups'), gi = groups.querySelectorAll('.pg').length;
    document.getElementById('add-photo-group').addEventListener('click', function () {
        groups.insertAdjacentHTML('beforeend', document.getElementById('photo-group-template').innerHTML.replace(/__G__/g, gi++));
        refreshColors();
    });
    groups.addEventListener('click', function (e) {
        var b = e.target.closest('[data-remove-group]'); if (b) b.closest('.pg').remove();
    });
    groups.addEventListener('change', function (e) {
        if (!e.target.classList.contains('pg-file')) return;
        var box = e.target.closest('.pg').querySelector('.pg-preview'); box.innerHTML = '';
        [].forEach.call(e.target.files, function (f) {
            var im = document.createElement('img'); im.src = URL.createObjectURL(f); im.alt = f.name;
            im.style.cssText = 'width:64px;height:64px;border-radius:8px;object-fit:cover'; box.appendChild(im);
        });
    });
    refreshColors();
})();
</script>
</div>
@endsection
