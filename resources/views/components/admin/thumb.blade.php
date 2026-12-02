@props(['url' => null])
@if ($url)
    <img src="{{ $url }}" alt="" class="thumb" loading="lazy">
@else
    <span class="thumb--empty"><x-icon name="image" /></span>
@endif
