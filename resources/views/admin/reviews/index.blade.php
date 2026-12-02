@extends('layouts.app')
@section('title', 'Ulasan')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Ulasan</h1><p class="sub2">Pantau dan moderasi ulasan produk dari pelanggan.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="star" label="Total Ulasan" :value="$total"/>
        <x-stat icon="star" label="Rating Rata-rata" :value="$total ? number_format($avg, 1, ',', '.') : '-'"/>
        <x-stat icon="file" label="Menunggu Moderasi" :value="$pending"/>
        <x-stat icon="arch" label="Disembunyikan" :value="$hidden"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari produk atau pelanggan...', 'selects' => [
            'rating' => ['label' => 'Semua Rating', 'options' => [5 => 'Bintang 5', 4 => 'Bintang 4', 3 => 'Bintang 3', 2 => 'Bintang 2', 1 => 'Bintang 1']],
            'status' => ['label' => 'Semua Status', 'options' => ['published' => 'Tayang', 'pending' => 'Menunggu', 'hidden' => 'Disembunyikan']],
        ]])
        <div class="tw"><table>
            <tr><th>Produk</th><th>Pelanggan</th><th>Rating</th><th>Ulasan</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr>
            @forelse ($reviews as $r)
                <tr>
                    <td><div class="pc"><x-thumb :path="$r->product?->images->sortByDesc('is_primary')->first()?->image_path"/><div>{{ $r->product->name ?? '-' }}</div></div></td>
                    <td>{{ $r->user->username ?? '-' }}</td>
                    <td style="color:#f5a623">{{ str_repeat('★', $r->rating) }}{{ str_repeat('☆', 5 - $r->rating) }}</td>
                    <td style="white-space:normal;max-width:260px">{{ \Illuminate\Support\Str::limit($r->comment, 90) ?: '-' }}</td>
                    <td>{{ $r->created_at?->format('d M Y') }}</td>
                    <td><x-badge type="review" :value="$r->status"/></td>
                    <td>
                        @if ($r->status !== 'published')<form class="inl" method="post" action="{{ route('admin.reviews.status', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="published"><button class="lk">Tayangkan</button></form>@endif
                        @if ($r->status !== 'hidden')<form class="inl" method="post" action="{{ route('admin.reviews.status', $r) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="hidden"><button class="lk dg">Sembunyikan</button></form>@endif
                    </td>
                </tr>
            @empty<tr><td colspan="7">Belum ada ulasan. Ulasan masuk dari pelanggan setelah toko menerima pesanan.</td></tr>@endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $reviews])
    </div>
</div>
<div>
    <div class="c"><div class="ch"><h3>Distribusi Rating</h3></div>
        @foreach ([5, 4, 3, 2, 1] as $star)<div class="li"><span style="color:#f5a623">★</span> {{ $star }}<em>{{ $dist[$star] ?? 0 }}</em></div>@endforeach
    </div>
@include('admin.partials.tip', ['text' => 'Ulasan baru perlu ditayangkan dulu sebelum tampil di halaman produk toko.'])
</div></div>
</div>
@endsection
