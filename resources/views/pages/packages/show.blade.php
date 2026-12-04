@php use App\Support\Text; @endphp
<x-layouts.app :title="$package->name.' - Paket Catering Sehat Medan'"
               :description="$package->tagline ?: \Illuminate\Support\Str::limit($package->description, 155) ?: $site->get('seo_packages_description')"
               :image="$package->imageUrl()" og-type="product">
    @push('schema')
        @php $productSchema = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $package->name,
            'description' => $package->tagline ?: $package->description,
            'image' => $package->imageUrl(),
            'brand' => ['@type' => 'Brand', 'name' => $site->get('site_name')],
            'offers' => $package->price !== null ? [
                '@type' => 'Offer', 'price' => $package->price, 'priceCurrency' => 'IDR',
                'url' => route('packages.show', $package),
            ] : null,
        ]); @endphp
        <script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
    @endpush

    <section class="page-hero page-hero--compact">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('packages.index') }}">Paket Catering</a></li>
                <li aria-current="page">{{ $package->name }}</li>
            </ol>
        </div>
    </section>

    <section class="section--tight pt-0">
        <div class="container detail">
            <div class="detail__media">
                <x-media :src="$package->imageUrl()" :alt="$package->name.' - catering sehat Medan'" ratio="4x3" :eager="true" width="1200" height="900" sizes="(min-width: 900px) 560px, 100vw" />

                @if ($package->items->isNotEmpty())
                    <div class="detail__box">
                        <h2>Isi Paket</h2>
                        <ul class="check-list m-0">
                            @foreach ($package->items as $item)<li><x-icon name="check" />{{ $item->content }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                @if ($nutrition = Text::lines($package->nutrition_info))
                    <div class="detail__box">
                        <h2>Informasi Nutrisi</h2>
                        <ul class="check-list m-0">
                            @foreach ($nutrition as $line)<li><x-icon name="check" />{{ $line }}</li>@endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="detail__info sticky-cta">
                @if ($package->is_highlighted)<span class="badge badge--accent">Paling Diminati</span>@endif
                <h1 class="mt-sm">{{ $package->name }}</h1>
                @if ($package->tagline)<p class="lead">{{ $package->tagline }}</p>@endif
                <x-price :amount="$package->price" :unit="$package->price_unit" />

                @if ($package->duration || $package->portion)
                    <ul class="meta-list">
                        @if ($package->duration)<li><x-icon name="calendar" />Durasi: {{ $package->duration }}</li>@endif
                        @if ($package->portion)<li><x-icon name="bowl" />Porsi: {{ $package->portion }}</li>@endif
                    </ul>
                @endif

                @foreach (Text::paragraphs($package->description) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach

                @if ($proteins = $package->proteinList())
                    <div class="detail__box">
                        <h2>Pilihan Protein</h2>
                        <ul class="chip-list chip-list--lg">
                            @foreach ($proteins as $protein)<li>{{ $protein }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                @if ($package->vegetableLabel() || $package->carb_info || $package->fruit_info)
                    <dl class="spec-list spec-list--boxed">
                        @if ($package->vegetableLabel())<div><dt><x-icon name="leaf" /> Sayuran</dt><dd>{{ $package->vegetableLabel() }}</dd></div>@endif
                        @if ($package->carb_info)<div><dt><x-icon name="bowl" /> Karbohidrat</dt><dd>{{ $package->carb_info }}</dd></div>@endif
                        @if ($package->fruit_info)<div><dt><x-icon name="heart" /> Buah</dt><dd>{{ $package->fruit_info }}</dd></div>@endif
                    </dl>
                @endif

                @if ($package->delivery_info)
                    <p class="package-card__delivery"><x-icon name="truck" /><span>{{ $package->delivery_info }} <a href="#pengiriman">Lihat ketentuan ongkir</a></span></p>
                @endif

                @php
                    $durations = Text::lines($site->get('order_duration_options'));
                    $meals = Text::lines($site->get('order_meal_options'));
                @endphp
                <form class="order-form" method="get" action="{{ route('packages.order', $package) }}"{!! $wa->isConfigured() ? ' target="_blank"' : '' !!}>
                    <p class="order-form__title">Konsultasi & pesan via WhatsApp <small>Semua pilihan opsional, bisa dibahas saat konsultasi.</small></p>
                    <div class="order-form__grid">
                        @if ($durations)
                            <label>Durasi
                                <select name="durasi"><option value="">Belum ditentukan</option>@foreach ($durations as $option)<option>{{ $option }}</option>@endforeach</select>
                            </label>
                        @endif
                        @if ($meals)
                            <label>Jumlah meal
                                <select name="meal"><option value="">Belum ditentukan</option>@foreach ($meals as $option)<option>{{ $option }}</option>@endforeach</select>
                            </label>
                        @endif
                        <label>Jumlah paket
                            <input type="number" name="jumlah" min="1" max="99" inputmode="numeric" placeholder="Contoh: 1">
                        </label>
                        <label>Area pengiriman
                            <input type="text" name="area" maxlength="100" placeholder="Contoh: Medan Johor">
                        </label>
                    </div>
                    @php $packagePolicies = $deliveryPolicies->filter(fn ($policy) => $policy->appliesTo($package)); @endphp
                    @if ($packagePolicies->isNotEmpty())
                        <div class="order-form__policies">
                            <p><x-icon name="truck" /> Ketentuan ongkir untuk {{ $package->name }}</p>
                            <ul>
                                @foreach ($packagePolicies as $policy)
                                    <li><strong>{{ $policy->feeLabel() }}</strong> &middot; {{ $policy->name }}@if ($conditions = $policy->conditions()) <span>({{ implode(', ', $conditions) }})</span>@endif</li>
                                @endforeach
                            </ul>
                            <small>Biaya ongkir final dikonfirmasi admin melalui WhatsApp sesuai area pengiriman. <a href="#pengiriman">Lihat semua ketentuan</a></small>
                        </div>
                    @endif
                    <div class="btn-group">
                        <button type="submit" class="btn btn--accent"><x-icon name="whatsapp" /> {{ $wa->name() ? 'Pesan ke '.$wa->name() : 'Konsultasi & Pesan' }}</button>
                        <a href="{{ route('packages.index') }}#perbandingan" class="btn btn--outline">Bandingkan Paket</a>
                    </div>
                </form>

                @if ($wa->nutrition()->isConfigured())
                    <div class="nutrition-ask">
                        <p><strong>Ingin tahu apakah paket ini sesuai kebutuhan gizi Anda?</strong> {{ $wa->nutrition()->title() }} siap membantu.</p>
                        <x-wa-buttons only="nutrition" secondary="btn btn--outline btn--sm" :nutrition-link="$wa->nutrition()->linkAbout('Paket yang saya pertimbangkan: '.$package->name)" />
                    </div>
                @endif

                @if ($advantages = $package->advantageList())
                    <div class="detail__box">
                        <h2>Keunggulan Paket</h2>
                        <ul class="check-list m-0">
                            @foreach ($advantages as $advantage)<li><x-icon name="check" />{{ $advantage }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                @if ($package->additional_info)
                    <div class="detail__box">
                        <h2>Informasi Tambahan</h2>
                        @foreach (Text::paragraphs($package->additional_info) as $paragraph)
                            <p class="text-muted">{!! nl2br(e($paragraph)) !!}</p>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($package->menus->isNotEmpty())
        <section class="section">
            <div class="container">
                <x-section-head eyebrow="Pilihan Menu" :title="'Menu yang termasuk dalam '.$package->name" />
                <div class="menu-grid">
                    @foreach ($package->menus as $menu)
                        <x-menu-card :menu="$menu" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($otherPackages->isNotEmpty())
        <section class="section section--white">
            <div class="container">
                <x-section-head eyebrow="Paket Lainnya" title="Bandingkan dengan paket lain" />
                <div class="package-grid">
                    @foreach ($otherPackages as $other)
                        <x-package-card :package="$other" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.delivery', ['sectionClass' => 'section--sand'])

    <section class="section--tight">
        <div class="container">@include('partials.cta')</div>
    </section>
</x-layouts.app>
