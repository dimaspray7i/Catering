@php
    $pageTitle = $activeCategory ? 'Menu '.$activeCategory->name.' - Catering Sehat Medan' : $site->get('seo_menus_title');
    $pageDescription = $activeCategory?->description
        ? \Illuminate\Support\Str::limit($activeCategory->description, 155)
        : $site->get('seo_menus_description');
    $baseUrl = $activeCategory ? route('menus.category', $activeCategory) : route('menus.index');
@endphp
<x-layouts.app :title="$pageTitle" :description="$pageDescription" :canonical="$baseUrl" :noindex="$search !== ''">

    <section class="page-hero">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                @if ($activeCategory)
                    <li><a href="{{ route('menus.index') }}">Menu Makanan</a></li>
                    <li aria-current="page">{{ $activeCategory->name }}</li>
                @else
                    <li aria-current="page">Menu Makanan</li>
                @endif
            </ol>
            <h1>@if ($activeCategory)Menu <em>{{ $activeCategory->name }}</em>@else Menu Makanan <em>Sehat</em>@endif</h1>
            <p class="lead">{{ $activeCategory?->description ?: 'Jelajahi menu sehat untuk gain muscle, fat loss, chronic disease meal, dan menu harian bergizi. Klik menu untuk melihat detail dan informasi nutrisinya.' }}</p>
        </div>
    </section>

    <section class="section--tight pt-0">
        <div class="container">
            <div class="catalog-bar">
                <nav class="chips" aria-label="Filter kategori">
                    <a href="{{ route('menus.index', array_filter(['q' => $search])) }}" @class(['chip', 'is-active' => ! $activeCategory])>Semua</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('menus.category', [$category] + array_filter(['q' => $search])) }}" @class(['chip', 'is-active' => $activeCategory?->is($category)])>{{ $category->name }}</a>
                    @endforeach
                </nav>
                <form action="{{ $baseUrl }}" method="get" class="search-box" role="search">
                    <label for="menu-search" class="sr-only">Cari menu</label>
                    <x-icon name="search" />
                    <input type="search" id="menu-search" name="q" value="{{ $search }}" placeholder="Cari menu, mis. ayam, salad..." maxlength="100">
                </form>
            </div>

            @if ($search !== '')
                <p class="text-muted">
                    {{ $menus->total() }} hasil untuk &ldquo;<strong>{{ $search }}</strong>&rdquo;.
                    <a href="{{ $baseUrl }}">Hapus pencarian</a>
                </p>
            @endif

            @if ($menus->isNotEmpty())
                <div class="menu-grid">
                    @foreach ($menus as $menu)
                        <x-menu-card :menu="$menu" heading-tag="h2" />
                    @endforeach
                </div>
                {{ $menus->links() }}
            @else
                <div class="empty-state">
                    <span class="icon-circle"><x-icon name="search" /></span>
                    <h2>{{ $search !== '' ? 'Menu tidak ditemukan' : 'Menu segera hadir' }}</h2>
                    <p>{{ $search !== '' ? 'Coba kata kunci lain atau lihat semua kategori menu kami.' : 'Daftar menu sedang kami perbarui. Hubungi kami untuk mengetahui menu yang tersedia.' }}</p>
                    <a href="{{ $wa->link() }}" class="btn btn--accent"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Tanya Menu</a>
                </div>
            @endif
        </div>
    </section>

    <section class="section--tight">
        <div class="container">@include('partials.cta')</div>
    </section>
</x-layouts.app>
