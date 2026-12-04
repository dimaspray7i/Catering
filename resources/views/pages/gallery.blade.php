<x-layouts.app :title="($activeCategory ? 'Galeri '.$activeCategory : 'Galeri Foto').' - Catering Sehat Medan'"
               :description="'Dokumentasi makanan, dapur, dan aktivitas '.$site->get('site_name').' - catering sehat di '.$site->get('city', 'Medan').'.'"
               :canonical="route('gallery')" :noindex="(bool) $activeCategory || $galleries->currentPage() > 1">

    <section class="page-hero">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li aria-current="page">Galeri</li>
            </ol>
            <h1>Galeri <em>dapur kami</em></h1>
            <p class="lead">Intip proses, menu, dan keseharian {{ $site->get('site_name') }}. Klik foto untuk melihat lebih besar.</p>
        </div>
    </section>

    <section class="section--tight pt-0">
        <div class="container">
            @if ($categories->isNotEmpty())
                <div class="catalog-bar">
                    <nav class="chips" aria-label="Filter kategori galeri">
                        <a href="{{ route('gallery') }}" @class(['chip', 'is-active' => ! $activeCategory])>Semua</a>
                        @foreach ($categories as $category)
                            <a href="{{ route('gallery', ['kategori' => $category]) }}" @class(['chip', 'is-active' => $activeCategory === $category])>{{ $category }}</a>
                        @endforeach
                    </nav>
                </div>
            @endif

            @if ($galleries->isNotEmpty())
                <div class="gallery-grid">
                    @foreach ($galleries as $gallery)
                        <button type="button" class="gallery-item" data-lightbox="{{ $gallery->imageUrl() }}" data-lightbox-group="gallery" data-caption="{{ $gallery->title }}">
                            <x-media :src="$gallery->imageUrl()" :alt="$gallery->title" ratio="1" sizes="(min-width: 600px) 260px, 50vw" />
                            <span class="gallery-item__caption">{{ $gallery->title }}</span>
                        </button>
                    @endforeach
                </div>
                {{ $galleries->links() }}
            @else
                <div class="empty-state">
                    <span class="icon-circle"><x-icon name="image" /></span>
                    <h2 class="h3-size">Foto segera hadir</h2>
                    <p>Dokumentasi dapur dan menu kami sedang dipersiapkan. Sementara itu, lihat paket dan menu yang tersedia.</p>
                    <div class="btn-group btn-group--center">
                        <a href="{{ route('menus.index') }}" class="btn btn--primary">Lihat Menu</a>
                        @if ($site->get('instagram_url'))
                            <a href="{{ $site->get('instagram_url') }}" class="btn btn--outline" target="_blank" rel="noopener"><x-icon name="instagram" /> Instagram</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="section--tight">
        <div class="container">@include('partials.cta')</div>
    </section>
</x-layouts.app>
