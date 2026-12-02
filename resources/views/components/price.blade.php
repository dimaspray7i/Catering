@props(['amount' => null, 'unit' => null])
@if ($amount !== null)
    <div {{ $attributes->class('price') }}>{{ \App\Support\Text::rupiah($amount) }}@if ($unit) <small>/ {{ ltrim($unit, '/ ') }}</small>@endif</div>
@else
    <div {{ $attributes->class(['price', 'price--ask']) }}>Hubungi kami untuk harga</div>
@endif
