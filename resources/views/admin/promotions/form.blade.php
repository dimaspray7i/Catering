@php $editing = $promotion->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Promo' : 'Tambah Promo'">
    <div class="page-head">
        <div>
            <h1>{{ $editing ? 'Edit '.$promotion->title : 'Tambah Promo' }}</h1>
            <p>Kolom bertanda * wajib diisi.</p>
        </div>
        <a href="{{ route('admin.promotions.index') }}" class="btn btn--light">Kembali</a>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Isi Promo</h2>
                    <div class="fields fields--2">
                        <x-admin.field name="title" label="Judul Promo" :value="$promotion->title" required maxlength="150" placeholder="Contoh: Open Order Batch 5" />
                        <x-admin.field name="badge" label="Label Kecil" :value="$promotion->badge" maxlength="60" placeholder="Contoh: Promo Bulan Ini" help="Kosongkan untuk label 'Promo'." />
                    </div>
                    <x-admin.field name="description" label="Deskripsi" type="textarea" rows="4" :value="$promotion->description" help="Jelaskan isi dan syarat promo dengan jelas." />
                </section>
                <section class="card card__body fields">
                    <h2>Periode & Tombol</h2>
                    <div class="fields fields--2">
                        <x-admin.field name="starts_at" label="Tanggal Mulai" type="date" :value="$promotion->starts_at?->format('Y-m-d')" help="Opsional." />
                        <x-admin.field name="ends_at" label="Tanggal Berakhir" type="date" :value="$promotion->ends_at?->format('Y-m-d')" help="Promo otomatis disembunyikan setelah tanggal ini." />
                        <x-admin.field name="cta_label" label="Teks Tombol" :value="$promotion->cta_label" maxlength="60" placeholder="Ambil Promo" />
                        <x-admin.field name="cta_url" label="Link Tombol" type="url" :value="$promotion->cta_url" maxlength="500" help="Kosongkan agar tombol membuka WhatsApp dengan nama promo." />
                    </div>
                </section>
            </div>
            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Publikasi</h2>
                    <x-admin.toggle name="is_active" label="Promo aktif" help="Nonaktifkan untuk menyembunyikan tanpa menghapus." :checked="$promotion->is_active" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$promotion->sort_order ?? 0" />
                </section>
                <section class="card card__body">
                    <x-admin.image :url="$promotion->imageUrl()" label="Gambar / Banner Promo" help="Opsional. JPG, PNG, atau WebP, maks. 5 MB. Rasio 4:3 direkomendasikan." />
                </section>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.promotions.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan Promo</button>
        </div>
    </form>
</x-layouts.admin>
