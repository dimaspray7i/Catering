<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk · Admin {{ $site->get('site_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<main class="auth">
    <div class="card auth__card">
        <div class="auth__brand">
            <span class="sidebar__mark"><x-icon name="leaf" /></span>
            <span>{{ $site->get('site_name') }}<br><small class="text-muted">Panel Admin</small></span>
        </div>
        <h1>Masuk ke panel admin</h1>
        <p class="text-muted">Kelola paket, menu, dan konten website.</p>

        <form method="post" action="{{ route('admin.login.store') }}" class="fields mt-1">
            @csrf
            <x-admin.field name="email" label="Email" type="email" required autofocus autocomplete="username" />
            <x-admin.field name="password" label="Password" type="password" required autocomplete="current-password" />
            <label class="check-inline"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit" class="btn btn--primary">Masuk</button>
        </form>
    </div>
</main>
</body>
</html>
