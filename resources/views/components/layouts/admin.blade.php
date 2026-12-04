@props(['title' => 'Dashboard'])
@php
    $menu = [
        'Utama' => [
            ['admin.dashboard', 'admin.dashboard', 'grid', 'Dashboard'],
        ],
        'Katalog' => [
            ['admin.packages.index', 'admin.packages.*', 'box', 'Paket Catering'],
            ['admin.menus.index', 'admin.menus.*', 'bowl', 'Menu Makanan'],
            ['admin.categories.index', 'admin.categories.*', 'tag', 'Kategori Menu'],
        ],
        'Konten' => [
            ['admin.settings.edit', 'admin.settings.*', 'sliders', 'Konten Website'],
            ['admin.promotions.index', 'admin.promotions.*', 'percent', 'Promo'],
            ['admin.faqs.index', 'admin.faqs.*', 'message', 'FAQ'],
            ['admin.delivery-policies.index', 'admin.delivery-policies.*', 'truck', 'Kebijakan Ongkir'],
            ['admin.testimonials.index', 'admin.testimonials.*', 'star', 'Testimoni'],
            ['admin.galleries.index', 'admin.galleries.*', 'image', 'Galeri'],
            ['admin.certificates.index', 'admin.certificates.*', 'award', 'Sertifikat'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} · Admin {{ $site->get('site_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body>
<div class="admin">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar__brand">
            <span class="sidebar__mark"><x-icon name="leaf" /></span>
            <span>YummyTummyBelly<small>Panel Admin</small></span>
        </a>
        <nav aria-label="Menu admin">
            @foreach ($menu as $section => $items)
                <div class="sidebar__label">{{ $section }}</div>
                @foreach ($items as [$route, $pattern, $icon, $label])
                    <a href="{{ route($route) }}" @class(['is-active' => request()->routeIs($pattern)])><x-icon :name="$icon" />{{ $label }}</a>
                @endforeach
            @endforeach
        </nav>
        <nav class="sidebar__foot" aria-label="Akun">
            <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="external" />Lihat Website</a>
            <a href="{{ route('admin.account.edit') }}" @class(['is-active' => request()->routeIs('admin.account.*')])><x-icon name="user" />Akun Saya</a>
        </nav>
    </aside>

    <div class="main">
        <header class="topbar">
            <button type="button" class="btn btn--light btn--icon menu-btn" data-sidebar-toggle aria-label="Buka menu"><x-icon name="menu" /></button>
            <strong>{{ $title }}</strong>
            <div class="topbar__user">
                <span class="topbar__name">{{ auth()->user()->name }}</span>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--light btn--sm"><x-icon name="logout" /> Keluar</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if (session('success'))
                <div class="alert alert--success" role="status"><x-icon name="check" width="20" />{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert--error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert--error" role="alert">
                    <div>Periksa kembali isian berikut:
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
<script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
</body>
</html>
