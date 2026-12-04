@props(['url' => null])
@php
    // Lists show small thumbnails: use the 480px copy when it exists instead of the full photo.
    $small = $url ? preg_replace('/\.webp$/', '-480w.webp', $url) : null;
    $base = asset('uploads').'/';
    if ($small && (! str_starts_with($small, $base) || ! is_file(public_path('uploads/'.substr($small, strlen($base)))))) {
        $small = $url;
    }
@endphp
@if ($url)
    <img src="{{ $small }}" alt="" class="thumb" loading="lazy" decoding="async">
@else
    <span class="thumb--empty"><x-icon name="image" /></span>
@endif
