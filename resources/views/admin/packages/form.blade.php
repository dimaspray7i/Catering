@php $editing = $package->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Paket' : 'Tambah Paket'">
    <div class="page-head">
        <div>
            <h1>{{ $editing ? 'Edit '.$package->name : 'Tambah Paket Catering' }}</h1>
            <p>Kolom bertanda * wajib diisi. Kolom kosong tidak akan ditampilkan di website.</p>
        </div>
        <div class="actions">
            @if ($editing && $package->is_published)
                <a href="{{ route('packages.show', $package) }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="external" /> Lihat di website</a>
            @endif
            <a href="{{ route('admin.packages.index') }}" class="btn btn--light">Kembali</a>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.packages.update', $package) : route('admin.packages.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="form-grid">
            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Informasi Paket</h2>
                    <div class="fields fields--2">
                        <x-admin.field name="name" label="Nama Paket" :value="$package->name" required maxlength="120" placeholder="Contoh: Paket A" />
                        <x-admin.field name="slug" label="Slug URL" :value="$package->slug" maxlength="140" help="Opsional. Dibuat otomatis dari nama, mis. paket-a." />
                    </div>
                    <x-admin.field name="tagline" label="Tagline / Ringkasan Singkat" :value="$package->tagline" maxlength="200" help="Satu kalimat yang menjelaskan untuk siapa paket ini." />
                    <x-admin.field name="description" label="Deskripsi" type="textarea" rows="5" :value="$package->description" help="Pisahkan paragraf dengan baris kosong." />
                </section>

                <section class="card card__body fields">
                    <h2>Komposisi Menu</h2>
                    <x-admin.field name="protein_options" label="Pilihan Protein" type="textarea" rows="5" :value="$package->protein_options" help="Satu pilihan per baris, mis. Sapi (1x per minggu). Tampil di kartu paket, detail, dan tabel perbandingan." />
                    <div class="fields fields--2">
                        <x-admin.field name="vegetable_info" label="Jenis Sayuran" :value="$package->vegetable_info" maxlength="200" placeholder="Contoh: Sayuran organik" />
                        <x-admin.field name="carb_info" label="Karbohidrat" :value="$package->carb_info" maxlength="200" placeholder="Contoh: Pilihan karbohidrat beragam" />
                    </div>
                    <x-admin.field name="fruit_info" label="Buah" :value="$package->fruit_info" maxlength="200" placeholder="Contoh: Buah" help="Kosongkan bila paket tidak termasuk buah." />
                    <x-admin.field name="delivery_info" label="Informasi Pengiriman Paket Ini" type="textarea" rows="3" :value="$package->delivery_info" help="Ringkasan ongkir khusus paket ini. Ketentuan lengkap diatur di Konten Website, tab Pengiriman & Ongkir." />
                </section>

                <section class="card card__body fields">
                    <h2>Harga, Durasi & Porsi</h2>
                    <div class="fields fields--2">
                        <x-admin.field name="price" label="Harga" type="number" min="0" step="1" prefix="Rp" :value="$package->price" help="Angka saja tanpa titik. Kosongkan untuk menampilkan 'Hubungi kami'." />
                        <x-admin.field name="price_unit" label="Satuan Harga" :value="$package->price_unit" maxlength="50" placeholder="Contoh: meal, hari, minggu" />
                        <x-admin.field name="duration" label="Durasi Berlangganan" :value="$package->duration" maxlength="100" placeholder="Contoh: 5 hari / 20 hari" />
                        <x-admin.field name="portion" label="Jumlah Porsi / Frekuensi Makan" :value="$package->portion" maxlength="100" placeholder="Contoh: 2x makan per hari" />
                    </div>
                    <x-admin.field name="nutrition_info" label="Informasi Nutrisi (opsional)" type="textarea" rows="3" :value="$package->nutrition_info" help="Satu poin per baris, mis. kisaran kalori per hari. Isi hanya jika datanya tersedia." />
                </section>

                <section class="card card__body fields">
                    <h2>Isi, Fasilitas & Keunggulan</h2>
                    <x-admin.field name="items_text" label="Isi Paket / Fasilitas" type="textarea" rows="6" :value="old('items_text', $package->items->pluck('content')->implode(PHP_EOL))" help="Satu item per baris. Ditampilkan sebagai daftar ceklis dan di tabel perbandingan." />
                    <x-admin.field name="advantages" label="Keunggulan" type="textarea" rows="4" :value="$package->advantages" help="Satu keunggulan per baris." />
                    <x-admin.field name="additional_info" label="Informasi Tambahan" type="textarea" rows="4" :value="$package->additional_info" help="Mis. ketentuan pemesanan, jadwal pengiriman, catatan alergi." />
                </section>

                <section class="card card__body fields">
                    <h2>Menu yang Termasuk</h2>
                    @if ($categories->flatMap->menus->isNotEmpty())
                        <div class="check-grid">
                            @foreach ($categories as $category)
                                @if ($category->menus->isNotEmpty())
                                    <div class="check-group-title">{{ $category->name }}</div>
                                    @foreach ($category->menus as $menu)
                                        <label><input type="checkbox" name="menu_ids[]" value="{{ $menu->id }}" @checked(in_array($menu->id, array_map('intval', (array) $selectedMenus), true))> {{ $menu->name }}</label>
                                    @endforeach
                                @endif
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Belum ada menu. <a href="{{ route('admin.menus.create') }}">Tambahkan menu</a> terlebih dahulu, lalu pilih menu untuk paket ini.</p>
                    @endif
                </section>
            </div>

            <div class="form-stack">
                <section class="card card__body fields">
                    <h2>Publikasi</h2>
                    <x-admin.toggle name="is_published" label="Tampilkan di website" :checked="$package->is_published" />
                    <x-admin.toggle name="is_highlighted" label="Tandai sebagai paket unggulan" help="Diberi label 'Paling Diminati'. Aktifkan hanya jika sudah dikonfirmasi." :checked="$package->is_highlighted" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$package->sort_order ?? 0" help="Angka kecil tampil lebih dulu." />
                </section>
                <section class="card card__body">
                    <x-admin.image :url="$package->imageUrl()" label="Foto Paket" />
                </section>
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('admin.packages.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan Paket</button>
        </div>
    </form>
</x-layouts.admin>
