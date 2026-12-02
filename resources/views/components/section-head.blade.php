@props(['eyebrow' => null, 'title', 'text' => null, 'center' => false, 'tag' => 'h2'])
<div {{ $attributes->class(['section-head', 'section-head--center' => $center]) }}>
    @if ($eyebrow)<span class="eyebrow">{{ $eyebrow }}</span>@endif
    <{{ $tag }}>{{ $title }}</{{ $tag }}>
    @if ($text)<p>{{ $text }}</p>@endif
    {{ $slot }}
</div>
