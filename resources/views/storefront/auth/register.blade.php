@extends('layouts.store')

@section('title', 'Daftar — Kait & Khad')

@section('content')
<div class="wrap page">
    <div class="auth">
        <div class="auth-card">
            <h1>Buat akunmu</h1>
            <p class="auth-sub">Cukup sekali. Alamat pengirimanmu akan tersimpan untuk belanja berikutnya.</p>

            <form method="POST" action="{{ route('customer.register.store') }}" class="form" novalidate>
                @csrf
                <div class="field">
                    <label for="username">Nama</label>
                    <input id="username" name="username" value="{{ old('username') }}" autocomplete="name" autofocus required class="@error('username') has-error @enderror">
                    @error('username')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="@error('email') has-error @enderror">
                    @error('email')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required class="@error('password') has-error @enderror">
                    <p class="hint">Minimal 8 karakter.</p>
                    @error('password')<p class="error">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-lg btn-block">Daftar</button>
            </form>

            <p class="auth-alt">Sudah punya akun? <a class="text-link" href="{{ route('customer.login') }}">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
