<x-layouts.admin title="Dashboard">
    <div class="page-head">
        <div>
            <h1>Selamat datang, {{ auth()->user()->name }}</h1>
            <p>Ringkasan data website {{ $site->get('site_name') }}.</p>
        </div>
        <div class="actions">
            <a href="{{ route('admin.menus.create') }}" class="btn btn--light"><x-icon name="plus" /> Menu Baru</a>
            <a href="{{ route('admin.packages.create') }}" class="btn btn--primary"><x-icon name="plus" /> Paket Baru</a>
        </div>
    </div>

    <div class="stats">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="card stat">
                <div class="stat__label">{{ $stat['label'] }}</div>
                <div class="stat__value">{{ $stat['total'] }}</div>
                <div class="stat__sub">{{ $stat['sub'] }}</div>
            </a>
        @endforeach
    </div>

    <div class="dash-grid">
        <section class="card">
            <div class="card__head">
                <h2>Kelengkapan data bisnis</h2>
                <span class="badge badge--on">{{ collect($checklist)->where('done', true)->count() }}/{{ count($checklist) }}</span>
            </div>
            <ul class="checklist">
                @foreach ($checklist as $item)
                    <li @class(['is-done' => $item['done']])>
                        <a href="{{ $item['route'] }}">
                            <span class="dot">@if ($item['done'])<x-icon name="check" />@endif</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

        <section class="card">
            <div class="card__head">
                <h2>Menu terbaru</h2>
                <a href="{{ route('admin.menus.index') }}" class="btn btn--light btn--sm">Semua menu</a>
            </div>
            @if ($latestMenus->isNotEmpty())
                <div class="table-wrap">
                    <table class="table">
                        <tbody>
                            @foreach ($latestMenus as $menu)
                                <tr>
                                    <td class="col-thumb"><x-admin.thumb :url="$menu->imageUrl()" /></td>
                                    <td><div class="cell-title">{{ $menu->name }}</div><div class="cell-sub">{{ $menu->category?->name ?? 'Tanpa kategori' }}</div></td>
                                    <td><div class="actions"><a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn--light btn--sm">Edit</a></div></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty"><x-icon name="bowl" /><p>Belum ada menu. Mulai dengan menambahkan kategori lalu menu makanan.</p>
                    <a href="{{ route('admin.categories.index') }}" class="btn btn--primary">Kelola Kategori</a></div>
            @endif
        </section>
    </div>
</x-layouts.admin>
