@php
    use App\Support\Text;
    $intro = $site->get('about_intro') ?: (Text::paragraphs($site->get('intro_text'))[0] ?? null);
    $history = Text::paragraphs($site->get('about_history'));
    $journey = Text::pairs($site->get('about_journey'));
    $missions = Text::lines($site->get('mission'));
    $values = Text::pairs($site->get('values'));
    $advantages = Text::lines($site->get('advantages'));
@endphp
<x-layouts.app :title="$site->get('seo_about_title')" :description="$site->get('seo_about_description')">

    <section class="page-hero">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li aria-current="page">Tentang Kami</li>
            </ol>
            <h1>{{ $site->get('about_title', 'Tentang Kami') }}</h1>
            @if ($intro)<p class="lead">{{ $intro }}</p>@endif
        </div>
    </section>

    @if ($history || $site->get('about_image'))
        <section class="section section--white">
            <div class="container split">
                <div class="split__media">
                    <x-media :src="$site->get('about_image') ? asset('uploads/'.$site->get('about_image')) : null" :alt="'Dapur dan tim '.$site->get('site_name')" ratio="4x3" />
                </div>
                <div>
                    <span class="eyebrow">{{ $site->get('about_founded') ? 'Berdiri sejak '.$site->get('about_founded') : 'Cerita Kami' }}</span>
                    <h2>Awal perjalanan kami</h2>
                    <div class="prose">
                        @foreach ($history as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($journey)
        <section class="section">
            <div class="container split">
                <x-section-head eyebrow="Perjalanan Brand" title="Langkah demi langkah kami bertumbuh" />
                <ol class="timeline">
                    @foreach ($journey as $step)
                        <li><strong>{{ $step['title'] }}</strong>{{ $step['text'] }}</li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if ($site->get('vision') || $missions)
        <section class="section section--white">
            <div class="container grid grid-2">
                @if ($site->get('vision'))
                    <div class="vision-box">
                        <span class="eyebrow eyebrow--light">Visi</span>
                        <p>{{ $site->get('vision') }}</p>
                    </div>
                @endif
                @if ($missions)
                    <div>
                        <span class="eyebrow">Misi</span>
                        <h2>Misi kami</h2>
                        <ol class="mission-list">
                            @foreach ($missions as $mission)<li>{{ $mission }}</li>@endforeach
                        </ol>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($values)
        <section class="section">
            <div class="container">
                <x-section-head eyebrow="Nilai Perusahaan" title="Nilai yang kami pegang" :center="true" />
                <div class="grid grid-3">
                    @foreach ($values as $value)
                        <div class="value-card">
                            <span class="icon-circle value-card__icon"><x-icon :name="['heart', 'leaf', 'sparkle', 'shield', 'users', 'award'][$loop->index % 6]" /></span>
                            <h3>{{ $value['title'] }}</h3>
                            @if ($value['text'])<p>{{ $value['text'] }}</p>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($advantages)
        <section class="section section--white">
            <div class="container split">
                <x-section-head eyebrow="Keunggulan" title="Kenapa pelanggan memilih kami" />
                <ul class="check-list m-0">
                    @foreach ($advantages as $advantage)<li><x-icon name="check" />{{ $advantage }}</li>@endforeach
                </ul>
            </div>
        </section>
    @endif

    @if ($certificates->isNotEmpty())
        <section class="section" id="legalitas">
            <div class="container">
                <x-section-head eyebrow="Sertifikat & Legalitas" title="Legalitas dan sertifikasi usaha" :center="true"
                    text="Klik sertifikat untuk melihat dalam ukuran penuh." />
                <div class="grid grid-3">
                    @foreach ($certificates as $certificate)
                        <article class="cert-card">
                            <button type="button" class="gallery-item" data-lightbox="{{ $certificate->imageUrl() }}" data-lightbox-group="certificates" data-caption="{{ $certificate->name }}">
                                <x-media :src="$certificate->imageUrl()" :alt="$certificate->name" ratio="4x3" />
                                <span class="sr-only">Perbesar {{ $certificate->name }}</span>
                            </button>
                            <div class="cert-card__body">
                                <h3>{{ $certificate->name }}</h3>
                                <p>{{ collect([$certificate->issuer, $certificate->issued_at ? 'Terbit '.$certificate->issued_at->translatedFormat('j F Y') : $certificate->year])->filter()->implode(' · ') }}</p>
                                @if ($certificate->description)<p class="mt-sm">{{ $certificate->description }}</p>@endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($galleries->isNotEmpty())
        <section class="section section--white" id="dokumentasi">
            <div class="container">
                <div class="section-head section-head--row">
                    <div><span class="eyebrow">Dokumentasi</span><h2>Di balik <em>dapur kami</em></h2></div>
                    @if ($galleryTotal > $galleries->count())
                        <a href="{{ route('gallery') }}" class="link-arrow">Lihat semua {{ $galleryTotal }} foto <x-icon name="arrow-right" /></a>
                    @else
                        <a href="{{ route('gallery') }}" class="link-arrow">Buka galeri <x-icon name="arrow-right" /></a>
                    @endif
                </div>
                <div class="gallery-grid">
                    @foreach ($galleries as $gallery)
                        <button type="button" class="gallery-item" data-lightbox="{{ $gallery->imageUrl() }}" data-lightbox-group="about" data-caption="{{ $gallery->title }}">
                            <x-media :src="$gallery->imageUrl()" :alt="$gallery->title" ratio="1" sizes="(min-width: 600px) 260px, 50vw" />
                            <span class="gallery-item__caption">{{ $gallery->title }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section--tight">
        <div class="container">@include('partials.cta')</div>
    </section>
</x-layouts.app>
