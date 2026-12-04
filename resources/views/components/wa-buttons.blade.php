{{-- The two WhatsApp contacts as a pair of buttons: the main contact (consultation & orders) and the
     nutrition consultant. A contact without a number is left out. Names and numbers come from
     Admin > Konten Website > Kontak. --}}
@props([
    'primary' => 'btn btn--accent',
    'secondary' => 'btn btn--outline',
    'mainLink' => null,
    'mainLabel' => null,
    'nutritionLink' => null,
    'only' => null, // 'main' or 'nutrition' to show one of the two
])
@php
    $gizi = $wa->nutrition();
    $mainText = $mainLabel ?? ($wa->name() ? 'Hubungi '.$wa->name() : 'Chat WhatsApp');
    $giziText = $gizi->name() ? 'Konsultasi Gizi dengan '.$gizi->name() : ($gizi->role() ?? 'Konsultasi Gizi');
@endphp
@if ($wa->isConfigured() && $only !== 'nutrition')
    <a href="{{ $mainLink ?? $wa->link() }}" class="{{ $primary }}"{!! $wa->linkAttributes() !!} data-wa="main"
       aria-label="{{ $mainText }}{{ $wa->role() ? ' — '.$wa->role() : '' }} (WhatsApp)"><x-icon name="whatsapp" /> {{ $mainText }}</a>
@endif
@if ($gizi->isConfigured() && $only !== 'main')
    <a href="{{ $nutritionLink ?? $gizi->link() }}" class="{{ $secondary }}"{!! $gizi->linkAttributes() !!} data-wa="nutrition"
       aria-label="{{ $gizi->title() ?? $giziText }} (WhatsApp)"><x-icon name="whatsapp" /> {{ $giziText }}</a>
@endif
