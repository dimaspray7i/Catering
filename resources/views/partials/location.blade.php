@php
    // Contact & location block for the homepage; every value comes from Admin > Konten Website > Kontak.
    $fullAddress = $site->fullAddress();
    $instagram = $site->get('instagram_url');
@endphp
@if ($fullAddress || $wa->isConfigured())
    <section class="section section--white" id="lokasi">
        <div class="container location">
            <div class="location__text" data-reveal>
                <span class="eyebrow">Kontak &amp; Lokasi</span>
                <h2>Kunjungi atau hubungi kami di {{ $site->get('city', 'Medan') }}</h2>
                <ul class="contact-list">
                    @if ($fullAddress)
                        <li>
                            <span class="icon-circle"><x-icon name="map-pin" /></span>
                            <div><strong>Alamat</strong><a href="{{ $site->mapsLink() }}" target="_blank" rel="noopener">{{ $fullAddress }}</a></div>
                        </li>
                    @endif
                    <x-wa-contact-item :contact="$wa" :description="false" />
                    <x-wa-contact-item :contact="$wa->nutrition()" :description="false" />
                    @if ($instagram)
                        <li>
                            <span class="icon-circle"><x-icon name="instagram" /></span>
                            <div><strong>Instagram</strong><a href="{{ $instagram }}" target="_blank" rel="noopener">{{ '@'.trim(parse_url($instagram, PHP_URL_PATH) ?? '', '/') }}</a></div>
                        </li>
                    @endif
                </ul>
            </div>
            <div class="location__actions" data-reveal>
                @if ($wa->isConfigured())
                    <x-wa-buttons primary="btn btn--primary" secondary="btn btn--outline" />
                    <a href="{{ $wa->telLink() }}" class="btn btn--outline"><x-icon name="phone" /> Telepon{{ $wa->name() ? ' '.$wa->name() : '' }}</a>
                @endif
                @if ($fullAddress)
                    <a href="{{ $site->mapsLink() }}" class="btn btn--outline" target="_blank" rel="noopener"><x-icon name="map-pin" /> Lihat Lokasi</a>
                    <a href="{{ $site->directionsLink() }}" class="btn btn--outline" target="_blank" rel="noopener"><x-icon name="arrow-right" /> Petunjuk Arah</a>
                @endif
            </div>
        </div>
    </section>
@endif
