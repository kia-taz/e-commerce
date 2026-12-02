@extends('layouts.store')

@section('title', 'Profil Saya — Kait & Khad')

@section('content')
<div class="wrap page page-narrow">
    <div class="page-head"><h1>Akun saya</h1></div>
    @include('storefront.partials.account-nav', ['active' => 'account'])

    <form method="POST" action="{{ route('account.update') }}" class="panel form" novalidate>
        @csrf @method('PATCH')
        <div class="field">
            <label for="username">Nama</label>
            <input id="username" name="username" value="{{ old('username', $user->username) }}" required class="@error('username') has-error @enderror">
            @error('username')<p class="error">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" value="{{ $user->email }}" disabled>
            <p class="hint">Email dipakai untuk masuk dan tidak bisa diubah di sini.</p>
        </div>
        <div class="field">
            <label for="num_phone">Nomor HP <span class="opt">(boleh dikosongkan)</span></label>
            <input id="num_phone" name="num_phone" value="{{ old('num_phone', $user->num_phone) }}" inputmode="numeric" maxlength="12" placeholder="081234567890" class="@error('num_phone') has-error @enderror">
            @error('num_phone')<p class="error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn">Simpan perubahan</button>
    </form>
</div>
@endsection
