@php $editing = $testimonial->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Testimoni' : 'Tambah Testimoni'">
    <div class="page-head">
        <h1>{{ $editing ? 'Edit Testimoni' : 'Tambah Testimoni' }}</h1>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn--light">Kembali</a>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <section class="card card__body fields">
                <div class="fields fields--2">
                    <x-admin.field name="name" label="Nama Pelanggan" :value="$testimonial->name" required maxlength="100" help="Gunakan nama sesuai izin pelanggan (boleh inisial)." />
                    <x-admin.field name="info" label="Keterangan" :value="$testimonial->info" maxlength="150" placeholder="Contoh: Pelanggan Paket A" />
                </div>
                <x-admin.field name="content" label="Isi Testimoni" type="textarea" rows="5" :value="$testimonial->content" required maxlength="2000" />
                <x-admin.field name="rating" label="Rating" type="select" :value="$testimonial->rating" :options="[5 => '5 - Sangat puas', 4 => '4', 3 => '3', 2 => '2', 1 => '1']">
                    <option value="">Tanpa rating</option>
                </x-admin.field>
            </section>
            <div class="form-stack">
                <section class="card card__body fields">
                    <x-admin.toggle name="is_published" label="Tampilkan di website" :checked="$testimonial->is_published" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$testimonial->sort_order ?? 0" />
                </section>
                <section class="card card__body">
                    <x-admin.image name="photo" :url="$testimonial->imageUrl('photo')" label="Foto Pelanggan (opsional)" />
                </section>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan</button>
        </div>
    </form>
</x-layouts.admin>
