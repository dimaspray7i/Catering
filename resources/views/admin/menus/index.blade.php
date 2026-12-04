<x-layouts.admin title="Menu Makanan">
    <div class="page-head">
        <div>
            <h1>Menu Makanan</h1>
            <p>Kelola katalog menu: foto, harga, kategori, nutrisi, dan ketersediaan.</p>
        </div>
        @if ($categories->isNotEmpty())
            <a href="{{ route('admin.menus.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Menu</a>
        @endif
    </div>

    @if ($categories->isEmpty())
        <div class="alert alert--error">Buat minimal satu kategori sebelum menambahkan menu. <a href="{{ route('admin.categories.create') }}"><strong>Tambah kategori</strong></a></div>
    @endif

    @if ($incomplete)
        <div class="notice"><x-icon name="message" /><p><strong>{{ $incomplete }} menu perlu dilengkapi pemilik.</strong> Lihat catatan internal di tiap menu (tidak tampil di website). Setelah data dilengkapi, kosongkan catatannya.</p></div>
    @endif

    <form method="get" class="filters" role="search">
        <input type="search" name="q" value="{{ $search }}" class="input" placeholder="Cari nama menu..." aria-label="Cari menu">
        <select name="category" class="input" aria-label="Filter kategori" onchange="this.form.submit()">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn--light"><x-icon name="search" /> Cari</button>
    </form>

    <div class="card">
        @if ($menus->isNotEmpty())
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Foto</th><th>Menu</th><th>Harga</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($menus as $menu)
                            <tr>
                                <td class="col-thumb"><x-admin.thumb :url="$menu->imageUrl()" /></td>
                                <td>
                                    <div class="cell-title">{{ $menu->name }} @if ($menu->is_featured)<span class="badge badge--accent">Unggulan</span>@endif</div>
                                    @if ($menu->admin_note)<div class="cell-note"><x-icon name="message" /> {{ \Illuminate\Support\Str::limit($menu->admin_note, 110) }}</div>@endif
                                    <div class="cell-sub">{{ $menu->category?->name ?? 'Tanpa kategori' }}@if ($menu->calories) · {{ $menu->calories }} kkal @endif</div>
                                </td>
                                <td>{{ \App\Support\Text::rupiah($menu->price) ?? '–' }}</td>
                                <td>{{ $menu->sort_order }}</td>
                                <td>
                                    <span @class(['badge', 'badge--on' => $menu->is_published, 'badge--off' => ! $menu->is_published])>{{ $menu->is_published ? 'Tampil' : 'Disembunyikan' }}</span>
                                    @unless ($menu->is_available)<span class="badge badge--off">Habis</span>@endunless
                                    @if ($menu->admin_note)<span class="badge badge--warn">Perlu dilengkapi</span>@endif
                                </td>
                                <td><x-admin.row-actions :edit="route('admin.menus.edit', $menu)" :delete="route('admin.menus.destroy', $menu)" :label="$menu->name" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty"><x-icon name="bowl" /><p>{{ $search !== '' || request('category') ? 'Tidak ada menu yang cocok dengan filter.' : 'Belum ada menu.' }}</p></div>
        @endif
    </div>
    {{ $menus->links() }}
</x-layouts.admin>
