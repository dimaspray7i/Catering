@php
    // Shipping rules are managed in Admin > Konten Website > Pengiriman & Ongkir. No automatic fee calculation.
    $deliveryRules = \App\Support\Text::pairs($site->get('delivery_rules'));
    $deliveryIcons = ['map-pin', 'truck', 'tag', 'box', 'users'];
    $deliveryAsk = 'Halo '.$site->get('site_name').', saya ingin menanyakan ongkir ke area saya: ';
@endphp
@if ($deliveryRules)
    <section class="section {{ $sectionClass ?? '' }}" id="pengiriman">
        <div class="container">
            <x-section-head eyebrow="Pengiriman" :title="$site->get('delivery_title', 'Informasi Pengiriman & Gratis Ongkir')" :text="$site->get('delivery_intro')" :center="true" data-reveal />

            <ol class="delivery-grid" data-stagger>
                @foreach ($deliveryRules as $i => $rule)
                    <li class="delivery-rule">
                        <span class="delivery-rule__icon"><x-icon :name="$deliveryIcons[$i % count($deliveryIcons)]" /></span>
                        <div>
                            <h3>{{ $rule['title'] }}</h3>
                            @if ($rule['text'])<p>{{ $rule['text'] }}</p>@endif
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="delivery-note" data-reveal>
                <span class="delivery-note__icon"><x-icon name="shield" /></span>
                @if ($site->get('delivery_note'))<p>{{ $site->get('delivery_note') }}</p>@endif
                <a href="{{ $wa->link($deliveryAsk) }}" class="btn btn--primary btn--sm"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Tanyakan ongkir ke area saya</a>
            </div>
        </div>
    </section>
@endif
