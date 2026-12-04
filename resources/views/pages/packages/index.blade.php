@php
    use App\Support\Text;
    // Comparison rows are built from database fields and shown only when at least one package has data for them.
    $rows = [
        'Pilihan Protein' => fn ($p) => $p->proteinList(),
        'Sayuran' => fn ($p) => $p->vegetableLabel(),
        'Karbohidrat' => fn ($p) => $p->carb_info,
        'Buah' => fn ($p) => $p->fruit_info,
        'Keunggulan' => fn ($p) => $p->advantageList(),
        'Pengiriman' => fn ($p) => $p->delivery_info,
        'Durasi Berlangganan' => fn ($p) => $p->duration,
        'Jumlah Porsi' => fn ($p) => $p->portion,
        'Isi Paket' => fn ($p) => $p->items->pluck('content')->all(),
        'Informasi Nutrisi' => fn ($p) => Text::lines($p->nutrition_info),
        'Pilihan Menu' => fn ($p) => $p->menus->isNotEmpty() ? $p->menus->count().' menu' : null,
    ];
    $rows = array_filter($rows, fn ($resolver) => $packages->contains(fn ($p) => filled($resolver($p))));
@endphp
<x-layouts.app :title="$site->get('seo_packages_title')" :description="$site->get('seo_packages_description')">

    <section class="page-hero">
        <div class="container">
            <ol class="breadcrumb">
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li aria-current="page">Paket Catering</li>
            </ol>
            <h1>Paket Catering Sehat di <em>{{ $site->get('city', 'Medan') }}</em></h1>
            <p class="lead">Pilih paket yang paling sesuai dengan tujuan dan rutinitas Anda. Semua paket bisa dipesan langsung melalui WhatsApp.</p>
        </div>
    </section>

    <section class="section--tight pt-0">
        <div class="container">
            @if ($packages->isNotEmpty())
                <div class="package-grid">
                    @foreach ($packages as $package)
                        <x-package-card :package="$package" heading-tag="h2" />
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <span class="icon-circle"><x-icon name="bowl" /></span>
                    <h2>Paket catering segera hadir</h2>
                    <p>Informasi paket sedang kami perbarui. Hubungi kami untuk mengetahui pilihan paket yang tersedia saat ini.</p>
                    <a href="{{ $wa->link() }}" class="btn btn--accent"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Tanya Paket</a>
                </div>
            @endif
        </div>
    </section>

    @if ($packages->count() > 1 && $rows)
        <section class="section" id="perbandingan">
            <div class="container">
                <x-section-head eyebrow="Perbandingan" title="Bandingkan paket secara lengkap" :center="true"
                    text="Lihat perbedaan setiap paket dalam satu tabel agar Anda lebih mudah menentukan pilihan." />
                <div class="compare-wrap">
                    <table class="compare">
                        <thead>
                            <tr>
                                <th scope="col">Detail</th>
                                @foreach ($packages as $package)
                                    <th scope="col" @class(['is-highlighted' => $package->is_highlighted])>
                                        <a href="{{ route('packages.show', $package) }}" class="compare__link">{{ $package->name }}</a>
                                        <x-price :amount="$package->price" :unit="$package->price_unit" class="compare__price" />
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $label => $resolver)
                                <tr>
                                    <th scope="row">{{ $label }}</th>
                                    @foreach ($packages as $package)
                                        @php $value = $resolver($package); @endphp
                                        <td @class(['is-highlighted' => $package->is_highlighted])>
                                            @if (is_array($value))
                                                @if ($value)
                                                    <ul>@foreach ($value as $line)<li>{{ $line }}</li>@endforeach</ul>
                                                @else
                                                    <span class="text-muted">&ndash;</span>
                                                @endif
                                            @else
                                                {{ filled($value) ? $value : '–' }}
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            <tr>
                                <th scope="row">Konsultasi & Pesan</th>
                                @foreach ($packages as $package)
                                    <td @class(['is-highlighted' => $package->is_highlighted])>
                                        <a href="{{ $wa->orderLink('Paket', $package->name, $package->price, $package->price_unit) }}" class="btn btn--accent btn--sm"{!! $wa->linkAttributes() !!}><x-icon name="whatsapp" /> Pesan {{ $package->name }}</a>
                                    </td>
                                @endforeach
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="compare-hint">Geser tabel ke samping untuk melihat semua paket.</p>
            </div>
        </section>
    @endif

    @include('partials.delivery', ['sectionClass' => 'section--white'])

    <section class="section--tight">
        <div class="container">
            @include('partials.cta')
        </div>
    </section>

</x-layouts.app>
