@php use App\Support\Text; @endphp
<x-layouts.app :title="$menu->name.' - '.$menu->category->name"
               :description="$menu->short_description ?: \Illuminate\Support\Str::limit($menu->description, 155) ?: $site->get('seo_menus_description')"
               :image="$menu->imageUrl()" og-type="product">
    @push('schema')
        @php $productSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $menu->name,
            'description' => $menu->short_description ?: $menu->description,
            'image' => $menu->imageUrl(),
            'category' => $menu->category->name,
            'brand' => ['@type' => 'Brand', 'name' => $site->get('site_name')],
            'offers' => $menu->price !== null ? [
                '@type' => 'Offer', 'price' => $menu->price, 'priceCurrency' => 'IDR',
                'availability' => $menu->is_available ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'url' => route('menus.show', $menu),
            ] : null,
        ]); @endphp
        <script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="page-hero page-hero--compact">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('menus.index') }}">Menu Makanan</a></li>
                <li><a href="{{ route('menus.category', $menu->category) }}">{{ $menu->category->name }}</a></li>
                <li aria-current="page">{{ $menu->name }}</li>
            </ol>
        </div>
    </section>

    <section class="section--tight pt-0">
        <div class="container detail">
            <div class="detail__media">
                <x-media :src="$menu->imageUrl()" :alt="$menu->name.' - '.$menu->category->name" ratio="1" :eager="true" width="1000" height="1000" sizes="(min-width: 900px) 560px, 100vw" />
            </div>
            <div class="detail__info sticky-cta">
                <a href="{{ route('menus.category', $menu->category) }}" class="badge">{{ $menu->category->name }}</a>
                @unless ($menu->is_available)<span class="badge badge--muted">Sedang tidak tersedia</span>@endunless
                <h1 class="mt-sm">{{ $menu->name }}</h1>
                @if ($menu->short_description)<p class="lead">{{ $menu->short_description }}</p>@endif
                <div class="price">{{ Text::rupiah($menu->price) ?? 'Hubungi kami untuk harga' }}</div>

                @foreach (Text::paragraphs($menu->description) as $paragraph)
                    <p class="mt-sm">{!! nl2br(e($paragraph)) !!}</p>
                @endforeach

                @if ($menu->ingredients)
                    <div class="detail__box">
                        <h2>Bahan &amp; Komposisi</h2>
                        <p class="text-muted m-0">{!! nl2br(e($menu->ingredients)) !!}</p>
                    </div>
                @endif

                @if ($menu->hasNutrition())
                    <div class="detail__box">
                        <h2>Informasi Nutrisi</h2>
                        @if ($menu->calories !== null || $menu->protein !== null || $menu->carbs !== null || $menu->fat !== null)
                            <div class="nutrition">
                                <div><strong>{{ $menu->calories ?? '–' }}</strong><span>Kkal</span></div>
                                <div><strong>{{ Text::grams($menu->protein) }}</strong><span>Protein</span></div>
                                <div><strong>{{ Text::grams($menu->carbs) }}</strong><span>Karbo</span></div>
                                <div><strong>{{ Text::grams($menu->fat) }}</strong><span>Lemak</span></div>
                            </div>
                        @endif
                        @if ($menu->nutrition_notes)
                            <p class="text-muted mt-sm m-0">{!! nl2br(e($menu->nutrition_notes)) !!}</p>
                        @endif
                    </div>
                @endif

                <div class="btn-group my-md">
                    @if ($menu->is_available)
                        <a href="{{ $wa->orderLink('Menu', $menu->name, $menu->price) }}" class="btn btn--accent"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Pesan Menu Ini</a>
                    @else
                        <a href="{{ $wa->link('Halo, saya ingin menanyakan ketersediaan menu '.$menu->name.'.') }}" class="btn btn--outline"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Tanya Ketersediaan</a>
                    @endif
                    <a href="{{ route('packages.index') }}" class="btn btn--outline">Lihat Paket Catering</a>
                </div>
                @if ($wa->nutrition()->isConfigured())
                    <div class="nutrition-ask">
                        <p><strong>Punya pertanyaan gizi tentang menu ini?</strong> {{ $wa->nutrition()->title() }} siap membantu.</p>
                        <x-wa-buttons only="nutrition" secondary="btn btn--outline btn--sm" :nutrition-link="$wa->nutrition()->linkAbout('Menu yang ingin saya tanyakan: '.$menu->name)" />
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($relatedMenus->isNotEmpty())
        <section class="section section--white">
            <div class="container">
                <div class="section-head section-head--row">
                    <div><span class="eyebrow">Menu Serupa</span><h2>Menu {{ $menu->category->name }} lainnya</h2></div>
                    <a href="{{ route('menus.category', $menu->category) }}" class="link-arrow">Lihat semua <x-icon name="arrow-right" /></a>
                </div>
                <div class="menu-grid">
                    @foreach ($relatedMenus as $related)
                        <x-menu-card :menu="$related" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
