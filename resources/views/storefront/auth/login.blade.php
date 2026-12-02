@extends('layouts.store')

@section('title', 'Masuk — Kait & Khad')

@section('content')
<div class="wrap page">
    <div class="auth">
        <div class="auth-card">
            <h1>Selamat datang kembali</h1>
            <p class="auth-sub">Masuk untuk mulai belanja dan melihat pesananmu.</p>

            <form method="POST" action="{{ route('customer.login.attempt') }}" class="form" novalidate>
                @csrf
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" autofocus required class="@error('email') has-error @enderror">
                    @error('email')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required class="@error('password') has-error @enderror">
                    @error('password')<p class="error">{{ $message }}</p>@enderror
                </div>
                <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya di perangkat ini</label>
                <button type="submit" class="btn btn-lg btn-block">Masuk</button>
            </form>

            <p class="auth-alt">Belum punya akun? <a class="text-link" href="{{ route('customer.register') }}">Daftar gratis</a></p>
            <!--<p class="auth-alt"><a class="hint" href="{{ route('login') }}">Pemilik toko? Masuk ke panel admin</a></p>-->
        </div>
    </div>
</div>
@endsection
