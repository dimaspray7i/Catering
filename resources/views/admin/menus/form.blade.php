@php $editing = $menu->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Menu' : 'Tambah Menu'">
    <div class="page-head">
        <div>
            <h1>{{ $editing ? 'Edit '.$menu->name : 'Tambah Menu Makanan' }}</h1>
            <p>Kolom bertanda * wajib diisi.</p>
        </div>
        <div class="actions">
            @if ($editing && $menu->is_published && $menu->category?->is_active)
                <a href="{{ route('menus.show', $menu) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="external" /> Lihat di website</a>
            @endif
            <a href="{{ route('admin.menus.index') }}" class="btn btn--light">Kembali</a>
        </div>
    </div>

    @if ($categories->isEmpty())
        <div class="alert alert--error">Belum ada kategori. <a href="{{ route('admin.categories.create') }}"><strong>Tambah kategori</strong></a> terlebih dahulu.</div>
    @endif

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.menus.update', $menu) : route('admin.menus.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="form-grid">
            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Informasi Menu</h2>
                    <div class="fields fields--2">
                        <x-admin.field name="name" label="Nama Menu" :value="$menu->name" required maxlength="150" />
                        <x-admin.field name="category_id" label="Kategori" type="select" :value="$menu->category_id" required :options="$categories->pluck('name', 'id')->all()">
                            <option value="">Pilih kategori</option>
                        </x-admin.field>
                    </div>
                    <x-admin.field name="short_description" label="Deskripsi Singkat" :value="$menu->short_description" maxlength="255" help="Tampil di kartu katalog (maks. 255 karakter)." />
                    <x-admin.field name="description" label="Deskripsi Lengkap" type="textarea" rows="5" :value="$menu->description" help="Cara penyajian, rasa, dll. Pisahkan paragraf dengan baris kosong." />
                    <x-admin.field name="ingredients" label="Bahan / Komposisi (opsional)" type="textarea" rows="3" :value="$menu->ingredients" help="Mis. dada ayam, nasi merah, brokoli. Cantumkan alergen jika ada." />
                    <div class="fields fields--2">
                        <x-admin.field name="price" label="Harga" type="number" min="0" step="1" prefix="Rp" :value="$menu->price" help="Kosongkan untuk menampilkan 'Tanya harga'." />
                        <x-admin.field name="slug" label="Slug URL" :value="$menu->slug" maxlength="170" help="Opsional, dibuat otomatis." />
                    </div>
                </section>

                <section class="card card__body fields">
                    <h2>Informasi Nutrisi <span class="text-muted">(opsional)</span></h2>
                    <div class="fields fields--4">
                        <x-admin.field name="calories" label="Kalori (kkal)" type="number" min="0" :value="$menu->calories" />
                        <x-admin.field name="protein" label="Protein (g)" type="number" min="0" step="0.1" :value="$menu->protein" />
                        <x-admin.field name="carbs" label="Karbohidrat (g)" type="number" min="0" step="0.1" :value="$menu->carbs" />
                        <x-admin.field name="fat" label="Lemak (g)" type="number" min="0" step="0.1" :value="$menu->fat" />
                    </div>
                    <x-admin.field name="nutrition_notes" label="Catatan Nutrisi" type="textarea" rows="3" :value="$menu->nutrition_notes" help="Mis. rendah gula, tinggi serat. Isi hanya berdasarkan data yang valid." />
                </section>
            </div>

            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Status</h2>
                    <x-admin.toggle name="is_published" label="Tampilkan di website" :checked="$menu->is_published" />
                    <x-admin.toggle name="is_available" label="Tersedia untuk dipesan" help="Nonaktifkan jika menu sedang habis." :checked="$menu->is_available" />
                    <x-admin.toggle name="is_featured" label="Menu unggulan" help="Tampil di bagian Menu Pilihan beranda." :checked="$menu->is_featured" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$menu->sort_order ?? 0" help="Angka kecil tampil lebih dulu." />
                </section>
                <section class="card card__body fields">
                    <h2>Catatan Internal</h2>
                    <x-admin.field name="admin_note" label="Catatan untuk admin" type="textarea" rows="4" :value="$menu->admin_note" help="Tidak tampil di website. Mis. data yang masih perlu dilengkapi atau dikonfirmasi pemilik. Kosongkan jika data sudah lengkap." />
                </section>
                <section class="card card__body">
                    <x-admin.image :url="$menu->imageUrl()" label="Foto Makanan" help="Unggah foto baru, atau pilih foto yang sudah ada di galeri di bawah. JPG, PNG, atau WebP. Maks. 5 MB." />

                    <x-admin.media-picker name="library_image" :current="$menu->image" />
                </section>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.menus.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan Menu</button>
        </div>
    </form>
</x-layouts.admin>
