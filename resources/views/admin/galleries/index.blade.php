<x-layouts.admin title="Galeri">
    <div class="page-head">
        <div>
            <h1>Galeri & Dokumentasi</h1>
            <p>Foto tampil di halaman Tentang Kami. Foto unggulan juga tampil di beranda.</p>
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn--primary"><x-icon name="plus" /> Upload Foto</a>
    </div>

    @if ($galleries->isNotEmpty())
        <div class="gallery-admin">
            @foreach ($galleries as $gallery)
                <div class="card">
                    <x-admin.thumb :url="$gallery->imageUrl()" />
                    <div class="card__body">
                        <div class="cell-title">{{ $gallery->title }}</div>
                        <div class="cell-sub">{{ $gallery->category ?: 'Tanpa kategori' }} · Urutan {{ $gallery->sort_order }}</div>
                        @if ($menus = $usedBy->get($gallery->image))
                            <div class="cell-note cell-note--info"><x-icon name="bowl" /> Dipakai di menu: {{ $menus->pluck('name')->implode(', ') }}</div>
                        @endif
                        <div class="gallery-admin__foot">
                            <span>
                                <span @class(['badge', 'badge--on' => $gallery->is_published, 'badge--off' => ! $gallery->is_published])>{{ $gallery->is_published ? 'Tampil' : 'Disembunyikan' }}</span>
                                @if ($gallery->is_featured)<span class="badge badge--accent">Unggulan</span>@endif
                            </span>
                            <x-admin.row-actions :edit="route('admin.galleries.edit', $gallery)" :delete="route('admin.galleries.destroy', $gallery)" :label="$gallery->title" />
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{ $galleries->links() }}
    @else
        <div class="card empty"><x-icon name="image" /><p>Belum ada foto galeri.</p>
            <a href="{{ route('admin.galleries.create') }}" class="btn btn--primary"><x-icon name="plus" /> Upload Foto</a></div>
    @endif
</x-layouts.admin>
