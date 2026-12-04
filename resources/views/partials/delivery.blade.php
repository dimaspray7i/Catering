@php
    // Active rules from Admin > Kebijakan Ongkir. Shown as information only: no automatic fee calculation.
    $deliveryAsk = 'Halo '.($wa->name() ?? $site->get('site_name')).', saya ingin menanyakan ongkir ke area saya: ';
    $deliveryIcons = ['free' => 'truck', 'fixed' => 'tag', 'distance' => 'map-pin'];
@endphp
@if ($deliveryPolicies->isNotEmpty())
    <section class="section {{ $sectionClass ?? '' }}" id="pengiriman">
        <div class="container">
            <x-section-head eyebrow="Pengiriman" :title="$site->get('delivery_title', 'Informasi Pengiriman & Gratis Ongkir')" :text="$site->get('delivery_intro')" :center="true" data-reveal />

            <ol class="delivery-grid" data-stagger>
                @foreach ($deliveryPolicies as $policy)
                    <li @class(['delivery-rule', 'delivery-rule--fee' => $policy->fee_type !== 'free'])>
                        <span class="delivery-rule__icon"><x-icon :name="$deliveryIcons[$policy->fee_type] ?? 'truck'" /></span>
                        <div>
                            <span class="delivery-rule__fee">{{ $policy->feeLabel() }}</span>
                            <h3>{{ $policy->name }}</h3>
                            @if ($policy->description)<p>{{ $policy->description }}</p>@endif
                        </div>
                        @if ($conditions = $policy->conditions())
                            <ul class="delivery-rule__tags">@foreach ($conditions as $condition)<li>{{ $condition }}</li>@endforeach</ul>
                        @endif
                        @unless ($policy->is_confirmed)
                            <p class="delivery-rule__pending">Detail ketentuan dikonfirmasi saat pemesanan.</p>
                        @endunless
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
