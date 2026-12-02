@php $editing = $gallery->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Foto Galeri' : 'Upload Foto Galeri'">
    <div class="page-head">
        <h1>{{ $editing ? 'Edit Foto Galeri' : 'Upload Foto Galeri' }}</h1>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn--light">Kembali</a>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <section class="card card__body fields">
                <x-admin.field name="title" label="Judul" :value="$gallery->title" required maxlength="150" help="Juga dipakai sebagai teks alternatif (alt) gambar untuk SEO." />
                <x-admin.field name="category" label="Kategori" :value="$gallery->category" maxlength="100" list="gallery-categories" placeholder="Contoh: Dapur, Proses Masak, Pengiriman" />
                <datalist id="gallery-categories">
                    @foreach ($categoryOptions as $option)<option value="{{ $option }}">@endforeach
                </datalist>
                <x-admin.field name="description" label="Deskripsi" type="textarea" rows="3" :value="$gallery->description" />
            </section>
            <div class="form-stack">
                <section class="card card__body">
                    <x-admin.image :url="$gallery->imageUrl()" label="Foto" :required="! $editing" :removable="false" />
                </section>
                <section class="card card__body fields">
                    <x-admin.toggle name="is_published" label="Tampilkan di website" :checked="$gallery->is_published" />
                    <x-admin.toggle name="is_featured" label="Foto unggulan" help="Tampil di beranda dan di urutan pertama galeri." :checked="$gallery->is_featured" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$gallery->sort_order ?? 0" />
                </section>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.galleries.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan</button>
        </div>
    </form>
</x-layouts.admin>
