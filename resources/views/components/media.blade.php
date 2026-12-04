{{-- Image with graceful placeholder when no photo has been uploaded yet.
     Uploaded photos get a srcset of their smaller copies, so the browser picks the size the layout needs
     ("sizes" describes how wide the image is shown). --}}
@props(['src' => null, 'alt' => '', 'ratio' => '4x3', 'eager' => false, 'width' => 800, 'height' => 600, 'sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw'])
@php
    $uploadsBase = asset('uploads').'/';
    $srcset = $src && str_starts_with($src, $uploadsBase)
        ? app(\App\Services\ImageService::class)->srcset(substr($src, strlen($uploadsBase)))
        : null;
@endphp
@if ($src)
    <div {{ $attributes->class(['media', 'ratio-'.$ratio]) }}>
        <img src="{{ $src }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
             @if ($eager) fetchpriority="high" loading="eager" @else loading="lazy" @endif decoding="async">
        {{ $slot }}
    </div>
@else
    <div {{ $attributes->class(['media', 'media--placeholder', 'ratio-'.$ratio]) }} role="img" aria-label="{{ $alt }}">
        <x-icon name="leaf" stroke-width="1.5" />
        {{ $slot }}
    </div>
@endif
