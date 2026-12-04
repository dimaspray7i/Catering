@props(['package', 'headingTag' => 'h3', 'itemLimit' => 4])
<article @class(['package-card', 'is-highlighted' => $package->is_highlighted])>
    @if ($package->is_highlighted)<span class="package-card__ribbon"><x-icon name="star" width="14" height="14" /> Paling Diminati</span>@endif
    <a href="{{ route('packages.show', $package) }}" tabindex="-1" aria-hidden="true" class="zoom-hover">
        <x-media :src="$package->imageUrl()" :alt="$package->name.' - catering sehat Medan'" ratio="16x10" sizes="(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw" />
    </a>
    <div class="package-card__body">
        <{{ $headingTag }}><a href="{{ route('packages.show', $package) }}">{{ $package->name }}</a></{{ $headingTag }}>
        @if ($package->tagline)<p class="package-card__tagline">{{ $package->tagline }}</p>@endif
        <x-price :amount="$package->price" :unit="$package->price_unit" />

        @if ($package->duration || $package->portion)
            <ul class="meta-list">
                @if ($package->duration)<li><x-icon name="calendar" />{{ $package->duration }}</li>@endif
                @if ($package->portion)<li><x-icon name="bowl" />{{ $package->portion }}</li>@endif
            </ul>
        @endif

        @if ($proteins = $package->proteinList())
            <div class="package-card__group">
                <span class="package-card__label">Pilihan protein</span>
                <ul class="chip-list">
                    @foreach ($proteins as $protein)<li>{{ $protein }}</li>@endforeach
                </ul>
            </div>
        @endif

        @if ($advantages = $package->advantageList())
            <div class="package-card__group">
                <span class="package-card__label">Keunggulan</span>
                <ul class="check-list check-list--compact">
                    @foreach ($advantages as $advantage)<li><x-icon name="check" />{{ $advantage }}</li>@endforeach
                </ul>
            </div>
        @elseif ($package->vegetableLabel() || $package->carb_info || $package->fruit_info)
            <dl class="spec-list">
                @if ($package->vegetableLabel())<div><dt><x-icon name="leaf" /> Sayur</dt><dd>{{ $package->vegetableLabel() }}</dd></div>@endif
                @if ($package->carb_info)<div><dt><x-icon name="bowl" /> Karbo</dt><dd>{{ $package->carb_info }}</dd></div>@endif
                @if ($package->fruit_info)<div><dt><x-icon name="heart" /> Buah</dt><dd>{{ $package->fruit_info }}</dd></div>@endif
            </dl>
        @endif

        @if ($package->delivery_info)
            <p class="package-card__delivery"><x-icon name="truck" /><span>{{ $package->delivery_info }}</span></p>
        @endif

        @if ($package->items->isNotEmpty())
            <ul class="check-list">
                @foreach ($package->items->take($itemLimit) as $item)
                    <li><x-icon name="check" />{{ $item->content }}</li>
                @endforeach
                @if ($package->items->count() > $itemLimit)
                    <li class="check-list__more">+{{ $package->items->count() - $itemLimit }} lainnya</li>
                @endif
            </ul>
        @endif

        <div class="package-card__actions">
            <a href="{{ $wa->orderLink('Paket', $package->name, $package->price, $package->price_unit) }}" class="btn btn--accent"{!! $wa->linkAttributes() !!}>
                <x-icon name="whatsapp" /> Konsultasi & Pesan
            </a>
            <a href="{{ route('packages.show', $package) }}" class="btn btn--outline">Detail Paket</a>
        </div>
    </div>
</article>
