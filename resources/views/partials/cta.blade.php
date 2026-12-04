<div class="cta-band">
    <div>
        <span class="eyebrow eyebrow--light">Konsultasi & Pemesanan</span>
        <h2>{{ $site->get('cta_title', 'Siap mulai pola makan yang lebih sehat?') }}</h2>
        @if ($site->get('cta_text'))<p>{{ $site->get('cta_text') }}</p>@endif
    </div>
    <div class="btn-group">
        @if ($wa->isConfigured() && $wa->nutrition()->isConfigured())
            <x-wa-buttons primary="btn btn--lime" secondary="btn btn--ghost-light" />
        @else
            <a href="{{ $wa->link() }}" class="btn btn--lime"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Pesan via WhatsApp</a>
            <a href="{{ route('packages.index') }}" class="btn btn--ghost-light">Lihat Paket</a>
        @endif
    </div>
</div>
