@php
    use App\Support\Text;
    $fullAddress = $site->fullAddress();
    $hours = Text::pairs($site->get('operating_hours'));
    $steps = Text::pairs($site->get('how_steps'));
    $instagram = $site->get('instagram_url');
@endphp
<x-layouts.app :title="$site->get('seo_contact_title')" :description="$site->get('seo_contact_description')">

    <section class="page-hero">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li aria-current="page">Kontak</li>
            </ol>
            <h1>Hubungi &amp; Pesan Catering Sehat</h1>
            <p class="lead">Punya pertanyaan tentang paket, menu, atau jadwal pengiriman di {{ $site->get('city', 'Medan') }}? Tim kami siap membantu Anda memilih yang paling sesuai.</p>
        </div>
    </section>

    <section class="section--tight pt-0">
        <div class="container contact-grid">
            <div class="grid">
                <div class="contact-card">
                    <ul class="contact-list">
                        @if ($wa->isConfigured())
                            <x-wa-contact-item :contact="$wa" />
                            <x-wa-contact-item :contact="$wa->nutrition()" />
                            <li>
                                <span class="icon-circle"><x-icon name="phone" /></span>
                                <div><strong>Telepon{{ $wa->name() ? ' '.$wa->name() : '' }}</strong><a href="{{ $wa->telLink() }}">{{ $wa->displayNumber() }}</a></div>
                            </li>
                        @else
                            <li>
                                <span class="icon-circle"><x-icon name="whatsapp" /></span>
                                <div><strong>WhatsApp</strong><span class="text-muted">Nomor WhatsApp akan segera tersedia</span></div>
                            </li>
                        @endif
                        @if ($instagram)
                            <li>
                                <span class="icon-circle"><x-icon name="instagram" /></span>
                                <div><strong>Instagram</strong><a href="{{ $instagram }}" target="_blank" rel="noopener">{{ '@'.trim(parse_url($instagram, PHP_URL_PATH) ?? '', '/') }}</a></div>
                            </li>
                        @endif
                        @if ($site->get('email'))
                            <li>
                                <span class="icon-circle"><x-icon name="mail" /></span>
                                <div><strong>Email</strong><a href="mailto:{{ $site->get('email') }}">{{ $site->get('email') }}</a></div>
                            </li>
                        @endif
                        @if ($fullAddress)
                            <li>
                                <span class="icon-circle"><x-icon name="map-pin" /></span>
                                <div>
                                    <strong>Alamat</strong>
                                    <a href="{{ $site->mapsLink() }}" target="_blank" rel="noopener">{{ $fullAddress }}</a>
                                    <span class="contact-actions">
                                        <a href="{{ $site->mapsLink() }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm"><x-icon name="map-pin" /> Lihat Lokasi</a>
                                        <a href="{{ $site->directionsLink() }}" target="_blank" rel="noopener" class="btn btn--outline btn--sm"><x-icon name="arrow-right" /> Petunjuk Arah</a>
                                    </span>
                                </div>
                            </li>
                        @endif
                        @if ($site->get('delivery_area'))
                            <li>
                                <span class="icon-circle"><x-icon name="truck" /></span>
                                <div><strong>Area Pengiriman</strong><span>{{ $site->get('delivery_area') }}</span></div>
                            </li>
                        @endif
                    </ul>
                    @if ($wa->isConfigured())
                        <div class="contact-card__buttons my-md">
                            <x-wa-buttons primary="btn btn--accent btn--block" secondary="btn btn--outline btn--block" />
                        </div>
                    @endif
                </div>

                @if ($hours)
                    <div class="contact-card">
                        <h2 class="h3-size"><x-icon name="clock" class="inline-icon" /> Jam Operasional</h2>
                        <table class="hours">
                            @foreach ($hours as $row)
                                <tr><td>{{ $row['title'] }}</td><td>{{ $row['text'] }}</td></tr>
                            @endforeach
                        </table>
                    </div>
                @endif
            </div>

            <div class="grid">
                @if ($fullAddress && $site->mapEmbedUrl())
                    <iframe class="map-frame" title="Peta lokasi {{ $site->get('site_name') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            src="{{ $site->mapEmbedUrl() }}"></iframe>
                @endif

                @if ($steps)
                    <div class="contact-card">
                        <h2 class="h3-size">{{ $site->get('steps_title', 'Cara Pemesanan') }}</h2>
                        <ol class="steps">
                            @foreach ($steps as $step)<li><div><strong>{{ $step['title'] }}</strong>@if ($step['text'])<span>{{ $step['text'] }}</span>@endif</div></li>@endforeach
                        </ol>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($faqs->isNotEmpty())
        <section class="section" id="faq">
            <div class="container faq-layout">
                <x-section-head eyebrow="FAQ" :title="$site->get('faq_title', 'Pertanyaan yang sering diajukan')" text="Jawaban singkat seputar paket, menu, pemesanan, dan pengiriman." />
                @include('partials.faq', ['faqs' => $faqs])
            </div>
        </section>
    @endif

    <section class="section--tight">
        <div class="container">@include('partials.cta')</div>
    </section>
</x-layouts.app>
