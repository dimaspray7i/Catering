@props(['menu', 'headingTag' => 'h3'])
@php
    $nutri = array_filter([
        $menu->calories ? $menu->calories.' kkal' : null,
        $menu->protein !== null ? \App\Support\Text::grams($menu->protein).' protein' : null,
        $menu->carbs !== null ? \App\Support\Text::grams($menu->carbs).' karbo' : null,
    ]);
@endphp
<article class="menu-card">
    <x-media :src="$menu->imageUrl()" :alt="$menu->name" ratio="4x3">
        @unless ($menu->is_available)<span class="badge badge--muted media__badge">Sedang tidak tersedia</span>@endunless
    </x-media>
    <div class="menu-card__body">
        @if ($menu->category)<span class="menu-card__cat">{{ $menu->category->name }}</span>@endif
        <{{ $headingTag }}><a href="{{ route('menus.show', $menu) }}">{{ $menu->name }}</a></{{ $headingTag }}>
        @if ($menu->short_description)<p>{{ $menu->short_description }}</p>@endif
        @if ($nutri)
            <ul class="menu-card__nutri" aria-label="Informasi nutrisi">
                @foreach ($nutri as $value)<li>{{ $value }}</li>@endforeach
            </ul>
        @endif
        <div class="menu-card__foot">
            <span class="menu-card__price">{{ \App\Support\Text::rupiah($menu->price) ?? 'Tanya harga' }}</span>
            <span class="menu-card__go" aria-hidden="true"><x-icon name="arrow-right" /></span>
        </div>
    </div>
</article>
