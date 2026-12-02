@extends('layouts.app')
@section('title', 'Pelanggan')
@section('content')
@include('admin.partials.kp-style')
<div class="kp">
@include('admin.partials.flash')
<div class="hd"><div><h1>Pelanggan</h1><p class="sub2">Kelola akun pelanggan toko kamu.</p></div></div>
<div class="cols"><div>
    <div class="st">
        <x-stat icon="user" label="Total Pelanggan" :value="$counts->sum()"/>
        <x-stat icon="user" label="Aktif" :value="$counts['active'] ?? 0"/>
        <x-stat icon="user" label="Ditangguhkan" :value="$counts['suspended'] ?? 0"/>
        <x-stat icon="user" label="Nonaktif" :value="$counts['disabled'] ?? 0"/>
    </div>
    <div class="c">
        @include('admin.partials.filters', ['placeholder' => 'Cari nama, email, atau telepon...', 'selects' => [
            'status' => ['label' => 'Semua Status', 'options' => ['active' => 'Aktif', 'suspended' => 'Ditangguhkan', 'disabled' => 'Nonaktif']],
        ]])
        <div class="tw"><table>
            <tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Pesanan</th><th>Status</th><th>Terdaftar</th><th>Aksi</th></tr>
            @forelse ($users as $u)
                <tr><td>{{ $u->username }}</td><td>{{ $u->email }}</td><td>{{ $u->num_phone ?: '-' }}</td><td>{{ $u->orders_count }}</td>
                    <td><x-badge type="user" :value="$u->status"/></td><td>{{ $u->created_at?->format('d M Y') }}</td>
                    <td><a class="lk" href="{{ route('admin.customers.show', $u) }}">Lihat</a></td></tr>
            @empty
                <tr><td colspan="7">Belum ada pelanggan. Akun pelanggan dibuat saat mereka mendaftar di toko.</td></tr>
            @endforelse
        </table></div>
        @include('admin.partials.footer', ['p' => $users])
    </div>
</div>
<div>
@include('admin.partials.tip', ['text' => 'Pelanggan yang ditangguhkan atau dinonaktifkan tidak dapat melakukan pesanan baru.'])
</div></div>
</div>
@endsection
