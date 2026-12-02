@php
    $ctaUrl = $promotion->cta_url ?: $wa->link("Halo {$site->get('site_name')}, saya tertarik dengan promo: {$promotion->title}");
    $external = $promotion->cta_url ? ' target="_blank" rel="noopener"' : $wa->linkAttributes();
@endphp
<article class="promo" data-reveal>
    <div class="promo__body">
        <span class="promo__badge"><x-icon name="percent" /> {{ $promotion->badge ?: 'Promo' }}</span>
        <h3>{{ $promotion->title }}</h3>
        @if ($promotion->description)<p>{{ $promotion->description }}</p>@endif
        @if ($period = $promotion->periodLabel())
            <span class="promo__period"><x-icon name="calendar" /> {{ $period }}</span>
        @endif
        <a href="{{ $ctaUrl }}" class="btn btn--light"{!! $external !!}>
            @unless ($promotion->cta_url)<x-icon name="whatsapp" />@endunless
            {{ $promotion->cta_label ?: 'Ambil Promo' }}
        </a>
    </div>
    @if ($promotion->image)
        <x-media :src="$promotion->imageUrl()" :alt="$promotion->title" ratio="4x3" />
    @endif
</article>
