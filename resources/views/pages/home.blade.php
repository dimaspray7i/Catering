@php
    use App\Support\Text;

    // Headline: the part after a comma (or the last two words) gets the highlighted italic style.
    $heroTitle = $site->get('hero_title', 'Catering Sehat di Medan');
    if (str_contains($heroTitle, ',')) {
        [$headLead, $headEm] = array_map('trim', explode(',', $heroTitle, 2));
        $headLead .= ',';
    } else {
        $words = preg_split('/\s+/', trim($heroTitle));
        $headEm = implode(' ', array_splice($words, -min(2, count($words) - 1 ?: 1)));
        $headLead = implode(' ', $words);
    }

    $marquee = collect(Text::lines($site->get('services')))->merge($categories->pluck('name'))->unique()->values();
    $benefits = Text::pairs($site->get('why_items'));
    $benefitIcons = ['leaf', 'heart', 'sparkle', 'shield', 'truck', 'bowl'];
    $steps = Text::pairs($site->get('how_steps'));
    $introImage = $site->get('intro_image') ? asset('uploads/'.$site->get('intro_image')) : null;
    $aboutImage = $site->get('about_image') ? asset('uploads/'.$site->get('about_image')) : null;
    $city = $site->get('city', 'Medan');

    $faqSchema = $faqs->isEmpty() ? null : [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => $faqs->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq->question,
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq->answer],
        ])->all(),
    ];
@endphp
<x-layouts.app :title="$site->get('seo_home_title')" :description="$site->get('seo_home_description')">
    @if ($faqSchema)
        @push('schema')
            <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @endpush
    @endif

    {{-- C. Hero --}}
    <section class="hero">
        <div class="container">
            <div class="hero__text">
                @if ($site->get('hero_eyebrow'))<span class="eyebrow eyebrow--pill" data-hero>{{ $site->get('hero_eyebrow') }}</span>@endif
                <h1 data-hero style="--d:1">{{ $headLead }} <em>{{ $headEm }}</em></h1>
                @if ($site->get('hero_subtitle'))<p class="lead" data-hero style="--d:2">{{ $site->get('hero_subtitle') }}</p>@endif
                <div class="btn-group" data-hero style="--d:3">
                    <a href="{{ route('packages.index') }}" class="btn btn--primary">{{ $site->get('hero_cta_primary', 'Lihat Paket') }} <x-icon name="arrow-right" data-arrow /></a>
                    <a href="{{ $wa->link() }}" class="btn btn--outline"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> {{ $site->get('hero_cta_secondary', 'Konsultasi via WhatsApp') }}</a>
                </div>
                @if ($categories->isNotEmpty())
                    <ul class="hero__trust" aria-label="Program catering" data-hero style="--d:4">
                        @foreach ($categories->take(4) as $category)
                            <li><a href="{{ route('menus.category', $category) }}"><x-icon name="check" /> {{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="hero__media">
                <span class="hero__dots" aria-hidden="true"></span>
                <x-media :src="$site->get('hero_image') ? asset('uploads/'.$site->get('hero_image')) : null"
                         :alt="'Menu catering sehat '.$site->get('site_name')" ratio="4x5" :eager="true" width="640" height="800" sizes="(min-width: 900px) 520px, 90vw" />
                <div class="hero__seal" aria-hidden="true">
                    <svg class="hero__seal-text" viewBox="0 0 100 100"><defs><path id="seal-path" d="M50 50m-38 0a38 38 0 1 1 76 0a38 38 0 1 1-76 0"/></defs><text><textPath href="#seal-path">Healthy · Fresh · {{ $city }} · Healthy · Fresh ·</textPath></text></svg>
                    <x-icon name="leaf" />
                </div>
                @if ($site->get('hero_badge_title'))
                    <div class="hero__badge">
                        <span class="icon-circle icon-circle--lime"><x-icon name="truck" /></span>
                        <span><strong>{{ $site->get('hero_badge_title') }}</strong>{{ $site->get('hero_badge_text') ?: 'Area '.$city }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($marquee->isNotEmpty())
        <div class="marquee" aria-label="Layanan kami">
            <div class="marquee__track">
                @foreach ([false, true] as $duplicate)
                    <div class="marquee__item" @if ($duplicate) aria-hidden="true" @endif>
                        @foreach ($marquee as $item)<span>{{ $item }}</span><x-icon name="sparkle" />@endforeach
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- D. Trust & benefits --}}
    @if ($benefits)
        <section class="section">
            <div class="container">
                <x-section-head eyebrow="Keunggulan" :title="$site->get('why_title', 'Kenapa memilih kami?')" :center="true" data-reveal />
                <div class="benefit-grid" data-stagger>
                    @foreach ($benefits as $i => $benefit)
                        <div class="benefit" data-num="{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}">
                            <span class="icon-circle"><x-icon :name="$benefitIcons[$i % count($benefitIcons)]" /></span>
                            <h3>{{ $benefit['title'] }}</h3>
                            @if ($benefit['text'])<p>{{ $benefit['text'] }}</p>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- E. Catering programs (menu categories) --}}
    @if ($categories->isNotEmpty())
        <section class="section section--white section--curve">
            <div class="container">
                <div class="section-head section-head--row" data-reveal>
                    <div>
                        <span class="eyebrow">Program Catering</span>
                        <h2>{{ $site->get('programs_title', 'Program catering sesuai tujuan Anda') }}</h2>
                        @if ($site->get('programs_text'))<p>{{ $site->get('programs_text') }}</p>@endif
                    </div>
                    <a href="{{ $wa->link() }}" class="btn btn--outline btn--sm"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Bantu pilih program</a>
                </div>
                <div class="program-grid" data-stagger>
                    @foreach ($categories as $category)
                        <a href="{{ route('menus.category', $category) }}" class="program-card">
                            <x-media :src="$category->coverUrl()" :alt="'Program '.$category->name" ratio="4x5" sizes="(min-width: 1024px) 25vw, 50vw" />
                            <div class="program-card__body">
                                <span class="program-card__count">{{ $category->menus_count }} menu</span>
                                <h3>{{ $category->name }}</h3>
                                @if ($category->description)<p>{{ $category->description }}</p>@endif
                                <span class="link-arrow">Lihat menu <x-icon name="arrow-right" /></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- F. Packages --}}
    <section class="section" id="paket">
        <div class="container">
            <div class="section-head section-head--row" data-reveal>
                <div>
                    <span class="eyebrow">Paket & Pricelist</span>
                    <h2>Pilih paket yang <em>pas</em> untuk Anda</h2>
                    <p>Setiap paket dirancang untuk kebutuhan yang berbeda. Lihat ringkasannya, lalu bandingkan detailnya.</p>
                </div>
                @if ($packages->count() > 1)
                    <a href="{{ route('packages.index') }}#perbandingan" class="btn btn--outline btn--sm"><x-icon name="sliders" /> Bandingkan Paket</a>
                @endif
            </div>

            @if ($packages->isNotEmpty())
                <div class="package-grid" data-stagger>
                    @foreach ($packages as $package)
                        <x-package-card :package="$package" />
                    @endforeach
                </div>
            @else
                <div class="empty-state" data-reveal>
                    <span class="icon-circle"><x-icon name="bowl" /></span>
                    <h3>Paket catering segera hadir</h3>
                    <p>Informasi paket sedang kami perbarui. Hubungi kami untuk mengetahui pilihan paket yang tersedia saat ini.</p>
                    <a href="{{ $wa->link() }}" class="btn btn--accent"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Tanya Paket</a>
                </div>
            @endif
        </div>
    </section>

    {{-- F2. Delivery & free-shipping rules --}}
    @include('partials.delivery', ['sectionClass' => 'section--white'])

    {{-- G. Featured menu --}}
    @if ($featuredMenus->isNotEmpty())
        <section class="section section--sand section--curve" id="menu">
            <div class="container">
                <div class="section-head section-head--row" data-reveal>
                    <div>
                        <span class="eyebrow">Menu Pilihan</span>
                        <h2>Favorit dari <em>dapur kami</em></h2>
                    </div>
                    <a href="{{ route('menus.index') }}" class="link-arrow">Lihat semua menu <x-icon name="arrow-right" /></a>
                </div>
                <div class="menu-grid menu-grid--scroll" data-stagger>
                    @foreach ($featuredMenus as $menu)
                        <x-menu-card :menu="$menu" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- H. How it works --}}
    @if ($steps)
        <section class="section section--green">
            <div class="container">
                <x-section-head eyebrow="Cara Pemesanan" :title="$site->get('steps_title', 'Cara pesan catering kami')" :center="true" data-reveal />
                <ol class="steps-flow" style="--steps: {{ min(count($steps), 6) }}" data-stagger>
                    @foreach ($steps as $step)
                        <li>
                            <h3>{{ $step['title'] }}</h3>
                            @if ($step['text'])<p>{{ $step['text'] }}</p>@endif
                        </li>
                    @endforeach
                </ol>
                <div class="center-block" data-reveal>
                    <a href="{{ $wa->link() }}" class="btn btn--lime"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Mulai Konsultasi</a>
                </div>
            </div>
        </section>
    @endif

    {{-- I. About brand --}}
    <section class="section" id="tentang">
        <div class="container split split--reverse-mobile">
            <div class="split__media collage" data-reveal="left">
                <x-media :src="$introImage" :alt="'Tentang '.$site->get('site_name')" ratio="4x5" sizes="(min-width: 900px) 45vw, 100vw" />
                @if ($aboutImage && $aboutImage !== $introImage)
                    <x-media :src="$aboutImage" :alt="'Aktivitas '.$site->get('site_name')" ratio="1" class="collage__small" />
                @endif
                @if ($site->get('about_founded'))<span class="collage__tag">Sejak {{ $site->get('about_founded') }}</span>@endif
            </div>
            <div data-reveal="right">
                <span class="eyebrow">Kenalan dengan kami</span>
                <h2>{{ $site->get('intro_title', $site->get('site_name')) }}</h2>
                <div class="prose">
                    @foreach (Text::paragraphs($site->get('intro_text')) as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
                @if ($points = Text::lines($site->get('intro_points')))
                    <ul class="check-list">
                        @foreach ($points as $point)<li><x-icon name="check" />{{ $point }}</li>@endforeach
                    </ul>
                @endif
                <a href="{{ route('about') }}" class="btn btn--primary mt-lg">Selengkapnya tentang kami <x-icon name="arrow-right" data-arrow /></a>
            </div>
        </div>
    </section>

    {{-- J. Gallery --}}
    @if ($featuredGalleries->isNotEmpty())
        <section class="section section--white section--curve" id="galeri">
            <div class="container">
                <div class="section-head section-head--row" data-reveal>
                    <div><span class="eyebrow">Galeri</span><h2>Di balik <em>dapur kami</em></h2></div>
                    <a href="{{ route('gallery') }}" class="link-arrow">Lihat semua foto <x-icon name="arrow-right" /></a>
                </div>
                <div class="gallery-bento" data-stagger="zoom">
                    @foreach ($featuredGalleries as $gallery)
                        <button type="button" class="gallery-item" data-lightbox="{{ $gallery->imageUrl() }}" data-lightbox-group="home" data-caption="{{ $gallery->title }}">
                            <x-media :src="$gallery->imageUrl()" :alt="$gallery->title" ratio="1" :sizes="$loop->first ? '(min-width: 900px) 50vw, 100vw' : '(min-width: 900px) 25vw, 50vw'" />
                            <span class="gallery-item__caption">{{ $gallery->title }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- K. Testimonials --}}
    @if ($testimonials->isNotEmpty())
        <section class="section">
            <div class="container carousel" data-carousel>
                <div class="section-head section-head--row" data-reveal>
                    <div><span class="eyebrow">Testimoni</span><h2>Kata mereka tentang kami</h2></div>
                    @if ($testimonials->count() > 1)
                        <div class="carousel__nav">
                            <button type="button" class="carousel__btn" data-carousel-prev aria-label="Testimoni sebelumnya"><x-icon name="chevron-left" /></button>
                            <button type="button" class="carousel__btn" data-carousel-next aria-label="Testimoni berikutnya"><x-icon name="chevron-right" /></button>
                        </div>
                    @endif
                </div>
                <div class="testimonial-track" data-carousel-track data-stagger>
                    @foreach ($testimonials as $testimonial)
                        @include('partials.testimonial', ['testimonial' => $testimonial])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- L. FAQ --}}
    @if ($faqs->isNotEmpty())
        <section class="section section--sand section--curve" id="faq">
            <div class="container faq-layout">
                <x-section-head eyebrow="FAQ" :title="$site->get('faq_title', 'Pertanyaan yang sering diajukan')" data-reveal
                    text="Belum menemukan jawaban? Tanyakan langsung kepada kami.">
                    <a href="{{ $wa->link() }}" class="btn btn--accent btn--sm mt-sm"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Tanya via WhatsApp</a>
                </x-section-head>
                @include('partials.faq', ['faqs' => $faqs])
            </div>
        </section>
    @endif

    {{-- M. Promotion --}}
    @if ($promotions->isNotEmpty())
        <section class="section" id="promo">
            <div class="container">
                <x-section-head eyebrow="Promo" title="Penawaran yang sedang berlangsung" data-reveal />
                <div class="promo-list">
                    @foreach ($promotions as $promotion)
                        @include('partials.promo', ['promotion' => $promotion])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Contact & location (from Admin > Konten Website > Kontak) --}}
    @include('partials.location')

    {{-- N. Final CTA --}}
    <section class="section--tight">
        <div class="container" data-reveal="zoom">
            @include('partials.cta')
        </div>
    </section>

</x-layouts.app>
