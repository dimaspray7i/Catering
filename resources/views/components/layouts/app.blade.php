@props(['title' => null, 'description' => null, 'image' => null, 'canonical' => null, 'noindex' => false, 'ogType' => 'website'])
@php
    $siteName = $site->get('site_name', config('app.name'));
    $fullTitle = $title ? (str_contains($title, $siteName) ? $title : $title.' | '.$siteName) : $site->get('seo_home_title', $siteName);
    $metaDescription = \Illuminate\Support\Str::limit(strip_tags($description ?? $site->get('seo_home_description', '')), 160);
    $canonical ??= url()->current();
    $logoUrl = $site->get('logo') ? asset('uploads/'.$site->get('logo')) : null;
    $faviconUrl = $site->get('favicon') ? asset('uploads/'.$site->get('favicon')) : ($logoUrl ?? asset('favicon.ico'));
    $shareImage = $image ?? ($site->get('og_image') ? asset('uploads/'.$site->get('og_image')) : ($site->get('hero_image') ? asset('uploads/'.$site->get('hero_image')) : $logoUrl));
    $instagram = $site->get('instagram_url');
    $services = \App\Support\Text::lines($site->get('services'));
    $nav = [
        ['route' => 'home', 'label' => 'Home', 'active' => 'home', 'spy' => null],
        ['route' => 'packages.index', 'label' => 'Paket Catering', 'active' => 'packages.*', 'spy' => 'paket'],
        ['route' => 'menus.index', 'label' => 'Menu', 'active' => 'menus.*', 'spy' => 'menu'],
        ['route' => 'about', 'label' => 'Tentang Kami', 'active' => 'about', 'spy' => 'tentang'],
        ['route' => 'gallery', 'label' => 'Galeri', 'active' => 'gallery', 'spy' => 'galeri'],
        ['route' => 'contact', 'label' => 'Kontak', 'active' => 'contact', 'spy' => null],
    ];
    $announcement = $site->get('announcement_enabled') === '1' && filled($site->get('announcement_text'));
    $isHome = request()->routeIs('home');

    $schema = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'FoodEstablishment',
        '@id' => route('home').'#business',
        'name' => $siteName,
        'description' => $site->get('seo_home_description'),
        'url' => route('home'),
        'logo' => $logoUrl,
        'image' => $shareImage,
        'telephone' => $wa->number() ? '+'.$wa->number() : null,
        'email' => $site->get('email'),
        'priceRange' => $site->get('price_range'),
        'servesCuisine' => 'Healthy Food',
        'areaServed' => ['@type' => 'City', 'name' => $site->get('city', 'Medan')],
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $site->get('address'),
            'addressLocality' => $site->get('city', 'Medan'),
            'addressRegion' => $site->get('region'),
            'postalCode' => $site->get('postal_code'),
            'addressCountry' => 'ID',
        ]),
        'hasMap' => $site->get('maps_url'),
        'geo' => $site->mapCoordinates() ? ['@type' => 'GeoCoordinates', 'latitude' => (float) explode(',', $site->mapCoordinates())[0], 'longitude' => (float) explode(',', $site->mapCoordinates())[1]] : null,
        'sameAs' => $instagram ? [$instagram] : null,
    ]);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    @if ($noindex || ! app()->isProduction())<meta name="robots" content="noindex, follow">@endif
    @if ($site->get('google_site_verification'))<meta name="google-site-verification" content="{{ $site->get('google_site_verification') }}">@endif
    <meta name="theme-color" content="{{ $site->get('color_primary', '#536B48') }}">

    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if ($shareImage)<meta property="og:image" content="{{ $shareImage }}">@endif
    <meta name="twitter:card" content="{{ $shareImage ? 'summary_large_image' : 'summary' }}">

    <link rel="icon" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Web fonts load without blocking the first paint (text shows in the fallback font first). --}}
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" media="print" onload="this.media=&#39;all&#39;">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,600;0,9..144,700;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"></noscript>
    <script>if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('js-motion')}</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <style>:root{--primary:{{ $site->get('color_primary', '#536B48') }};--accent:{{ $site->get('color_accent', '#3E5235') }};}</style>

    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @stack('schema')
</head>
<body>
<a href="#main" class="skip-link">Langsung ke konten</a>

@if ($announcement)
    <div class="announce" role="region" aria-label="Pengumuman">
        <div class="container">
            <x-icon name="megaphone" />
            <span>{{ $site->get('announcement_text') }}</span>
            @if ($site->get('announcement_link'))
                <a href="{{ $site->get('announcement_link') }}">{{ $site->get('announcement_link_label', 'Selengkapnya') }}</a>
            @elseif ($wa->isConfigured())
                <a href="{{ $wa->link() }}"{!! $wa->linkAttributes() !!}>{{ $site->get('announcement_link_label', 'Tanya via WhatsApp') }}</a>
            @endif
        </div>
    </div>
@endif

<header class="site-header">
    <div class="container">
        <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} - Beranda">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="Logo {{ $siteName }}" width="138" height="46">
            @else
                <span class="brand__mark"><x-icon name="leaf" /></span>
                <span>YummyTummyBelly<small>Healthy Catering</small></span>
            @endif
        </a>

        <button type="button" class="nav-toggle" data-nav-toggle aria-controls="site-nav" aria-expanded="false" aria-label="Buka menu navigasi">
            <span data-icon-open><x-icon name="menu" /></span>
            <span data-icon-close hidden><x-icon name="x" /></span>
        </button>

        <nav id="site-nav" class="nav" aria-label="Navigasi utama">
            <ul class="nav__links">
                @foreach ($nav as $item)
                    <li><a href="{{ route($item['route']) }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif @if ($isHome && $item['spy']) data-spy="{{ $item['spy'] }}" @endif>{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
            @if ($wa->isConfigured() && $wa->nutrition()->isConfigured())
                {{-- Two contacts: a small chooser (native <details>, closed by app.js on outside click / Escape). --}}
                <details class="nav-contact" data-nav-contact>
                    <summary class="btn btn--accent btn--sm"><x-icon name="whatsapp" /> Konsultasi & Pesan <x-icon name="chevron-down" class="nav-contact__caret" /></summary>
                    <div class="nav-contact__panel">
                        @foreach ([$wa, $wa->nutrition()] as $contact)
                            <a href="{{ $contact->link() }}" class="nav-contact__item"{!! $contact->linkAttributes() !!} data-wa="{{ $loop->first ? 'main' : 'nutrition' }}">
                                <span class="icon-circle"><x-icon name="whatsapp" /></span>
                                <span>
                                    <strong>{{ $contact->name() ?? $contact->role() }}</strong>
                                    @if ($contact->name() && $contact->role())<em>{{ $contact->role() }}</em>@endif
                                    @if ($contact->description())<small>{{ $contact->description() }}</small>@endif
                                </span>
                            </a>
                        @endforeach
                    </div>
                </details>
            @else
                <a href="{{ $wa->link() }}" class="btn btn--accent btn--sm"{!! $wa->linkAttributes() !!}>
                    <x-icon name="whatsapp" /> Konsultasi & Pesan
                </a>
            @endif
            <p class="nav__cta-note">Tanya paket & menu langsung via WhatsApp</p>
        </nav>
    </div>
    <span class="scroll-progress" aria-hidden="true"></span>
</header>

<main id="main">
    {{ $slot }}
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <a href="{{ route('home') }}" class="brand">
                    <span class="brand__mark"><x-icon name="leaf" /></span>
                    <span>YummyTummyBelly<small>Healthy Catering</small></span>
                </a>
                @if ($site->get('brand_description'))<p>{{ $site->get('brand_description') }}</p>@endif
                <div class="socials">
                    @if ($wa->isConfigured())
                        <a href="{{ $wa->link() }}"{!! $wa->linkAttributes() !!} aria-label="WhatsApp"><x-icon name="whatsapp" /></a>
                    @endif
                    @if ($instagram)
                        <a href="{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="instagram" /></a>
                    @endif
                </div>
            </div>
            <div>
                <h2>Navigasi</h2>
                <ul>
                    @foreach ($nav as $item)
                        <li><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>
            @if ($services)
                <div>
                    <h2>Layanan</h2>
                    <ul>
                        @foreach ($services as $service)
                            <li><a href="{{ route('packages.index') }}">{{ $service }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div>
                <h2>Hubungi Kami</h2>
                <ul class="footer-contact">
                    @if ($wa->isConfigured())
                        <li><x-icon name="whatsapp" /><a href="{{ $wa->link() }}"{!! $wa->linkAttributes() !!} data-wa="main">{{ $wa->name() ?? 'WhatsApp' }} {{ $wa->displayNumber() }}@if ($wa->role())<small class="footer-contact__role">{{ $wa->role() }}</small>@endif</a></li>
                        @if ($wa->nutrition()->isConfigured())
                            <li><x-icon name="whatsapp" /><a href="{{ $wa->nutrition()->link() }}"{!! $wa->nutrition()->linkAttributes() !!} data-wa="nutrition">{{ $wa->nutrition()->name() ?? 'WhatsApp' }} {{ $wa->nutrition()->displayNumber() }}@if ($wa->nutrition()->role())<small class="footer-contact__role">{{ $wa->nutrition()->role() }}</small>@endif</a></li>
                        @endif
                        <li><x-icon name="phone" /><a href="{{ $wa->telLink() }}">Telepon {{ $wa->displayNumber() }}</a></li>
                    @endif
                    @if ($instagram)
                        <li><x-icon name="instagram" /><a href="{{ $instagram }}" target="_blank" rel="noopener">{{ '@'.trim(parse_url($instagram, PHP_URL_PATH) ?? '', '/') }}</a></li>
                    @endif
                    @if ($site->get('email'))
                        <li><x-icon name="mail" /><a href="mailto:{{ $site->get('email') }}">{{ $site->get('email') }}</a></li>
                    @endif
                    @if ($site->fullAddress())
                        <li><x-icon name="map-pin" /><span><a href="{{ $site->mapsLink() }}" target="_blank" rel="noopener">{{ $site->fullAddress() }}</a><br><a href="{{ $site->directionsLink() }}" target="_blank" rel="noopener" class="footer-contact__more">Petunjuk arah &rarr;</a></span></li>
                    @else
                        <li><x-icon name="map-pin" /><span>{{ collect([$site->get('city'), $site->get('region')])->filter()->implode(', ') }}</span></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} {{ $siteName }}. Hak cipta dilindungi.</span>
            <span>{{ $site->get('tagline') }}</span>
        </div>
    </div>
</footer>

@if ($wa->isConfigured())
    <a href="{{ $wa->link() }}" class="wa-float"{!! $wa->linkAttributes() !!} aria-label="Chat WhatsApp{{ $wa->title() ? ' '.$wa->title() : '' }}"><x-icon name="whatsapp" /></a>
@endif

<dialog id="lightbox" class="lightbox" aria-label="Pratinjau gambar">
    <button type="button" class="lightbox__close" data-lightbox-close aria-label="Tutup pratinjau"><x-icon name="x" /></button>
    <button type="button" class="lightbox__nav" data-lightbox-prev aria-label="Foto sebelumnya" hidden><x-icon name="chevron-left" /></button>
    <button type="button" class="lightbox__nav" data-lightbox-next aria-label="Foto berikutnya" hidden><x-icon name="chevron-right" /></button>
    <figure><img alt=""><figcaption></figcaption></figure>
</dialog>

<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
