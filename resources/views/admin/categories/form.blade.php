@php $editing = $category->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Kategori' : 'Tambah Kategori'">
    <div class="page-head">
        <h1>{{ $editing ? 'Edit '.$category->name : 'Tambah Kategori' }}</h1>
        <div class="actions">
            @if ($editing && $category->is_active)
                <a href="{{ route('menus.category', $category) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="external" /> Lihat di website</a>
            @endif
            <a href="{{ route('admin.categories.index') }}" class="btn btn--light">Kembali</a>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <section class="card card__body fields">
                <div class="fields fields--2">
                    <x-admin.field name="name" label="Nama Kategori" :value="$category->name" required maxlength="100" />
                    <x-admin.field name="slug" label="Slug URL" :value="$category->slug" maxlength="120" help="Opsional. Contoh: gain-muscle" />
                </div>
                <x-admin.field name="description" label="Deskripsi" type="textarea" rows="4" :value="$category->description" help="Tampil di halaman kategori dan sebagai meta description." />
            </section>
            <div class="form-stack">
                <section class="card card__body fields">
                    <x-admin.toggle name="is_active" label="Kategori aktif" help="Kategori nonaktif beserta menunya disembunyikan dari website." :checked="$category->is_active" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$category->sort_order ?? 0" />
                </section>
                <section class="card card__body">
                    <x-admin.image :url="$category->imageUrl()" label="Foto Kategori" help="Unggah foto baru, atau pilih foto yang sudah ada di galeri di bawah. Jika kosong, kartu program memakai foto menu pertama di kategori ini." />
                    <x-admin.media-picker name="library_image" :current="$category->image" />
                </section>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.categories.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan Kategori</button>
        </div>
    </form>
</x-layouts.admin>
