{{-- Image with graceful placeholder when no photo has been uploaded yet. --}}
@props(['src' => null, 'alt' => '', 'ratio' => '4x3', 'eager' => false, 'width' => 800, 'height' => 600])
@if ($src)
    <div {{ $attributes->class(['media', 'ratio-'.$ratio]) }}>
        <img src="{{ $src }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
             @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async">
        {{ $slot }}
    </div>
@else
    <div {{ $attributes->class(['media', 'media--placeholder', 'ratio-'.$ratio]) }} role="img" aria-label="{{ $alt }}">
        <x-icon name="leaf" stroke-width="1.5" />
        {{ $slot }}
    </div>
@endif
