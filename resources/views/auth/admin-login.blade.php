<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box}
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#f5f8ff;font-family:'DM Sans',system-ui,sans-serif;color:#14213d;padding:16px}
        .card{width:100%;max-width:400px;background:#fff;border:1px solid #e6ecf7;border-radius:16px;padding:32px;box-shadow:0 12px 40px rgba(20,33,61,.08)}
        .brand{display:flex;align-items:center;gap:12px;margin-bottom:24px}
        .brand img{width:44px;height:44px}
        .brand b{display:block;font-size:20px}.brand small{color:#5a6682;font-size:13px}
        h1{margin:0 0 4px;font-size:24px}.sub{margin:0 0 20px;color:#5a6682;font-size:14px}
        label{display:block;font-size:13px;font-weight:600;margin-bottom:6px}
        input[type=email],input[type=password]{width:100%;padding:12px;border:1px solid #d9e2f5;border-radius:10px;font:inherit;font-size:14px;margin-bottom:16px}
        input:focus{outline:2px solid #bcd0fb;border-color:#2f6fed}
        .row{display:flex;align-items:center;gap:8px;margin-bottom:20px;font-size:13px}
        button{width:100%;padding:12px;border:0;border-radius:10px;background:#2f6fed;color:#fff;font:inherit;font-size:15px;font-weight:600;cursor:pointer}
        button:hover{background:#2457c5}
        .err{background:#fde6e6;color:#b42323;border-radius:10px;padding:10px 12px;font-size:13px;margin-bottom:16px}
        a.back{display:block;text-align:center;margin-top:16px;font-size:13px;color:#2457c5;text-decoration:none}
    </style>
</head>
<body>
<main class="card">
    <div class="brand"><img src="{{ \App\Support\Site::logoUrl() ?? asset('images/logo.png') }}" alt=""><div><b>{{ \App\Support\StoreSettings::name() }}</b><small>Admin Panel</small></div></div>
    <h1>Masuk</h1>
    <p class="sub">Halaman ini khusus admin toko.</p>
    @if ($errors->any())<div class="err" role="alert">{{ $errors->first() }}</div>@endif
    <form method="post" action="{{ route('login.attempt') }}">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" required autocomplete="current-password">
        <div class="row"><input id="remember" type="checkbox" name="remember" value="1"><label for="remember" style="margin:0;font-weight:400">Ingat saya</label></div>
        <button type="submit">Masuk</button>
    </form>
    <a class="back" href="{{ route('store.home') }}">&larr; Kembali ke toko</a>
</main>
</body>
</html>
