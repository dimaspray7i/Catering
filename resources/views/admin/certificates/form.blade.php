@php $editing = $certificate->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit Sertifikat' : 'Tambah Sertifikat'">
    <div class="page-head">
        <h1>{{ $editing ? 'Edit '.$certificate->name : 'Tambah Sertifikat' }}</h1>
        <a href="{{ route('admin.certificates.index') }}" class="btn btn--light">Kembali</a>
    </div>

    <form method="post" enctype="multipart/form-data" action="{{ $editing ? route('admin.certificates.update', $certificate) : route('admin.certificates.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <section class="card card__body fields">
                <x-admin.field name="name" label="Nama Sertifikat" :value="$certificate->name" required maxlength="150" placeholder="Contoh: Sertifikat Halal, NIB, PIRT" />
                <x-admin.field name="issuer" label="Lembaga Penerbit" :value="$certificate->issuer" maxlength="150" />
                <div class="fields fields--2">
                    <x-admin.field name="issued_at" label="Tanggal Terbit" type="date" :value="$certificate->issued_at?->format('Y-m-d')" :max="now()->format('Y-m-d')" help="Opsional." />
                    <x-admin.field name="year" label="Tahun" type="number" min="1950" :max="now()->year + 1" :value="$certificate->year" help="Diisi otomatis dari tanggal terbit jika kosong." />
                </div>
                <x-admin.field name="description" label="Deskripsi" type="textarea" rows="3" :value="$certificate->description" />
            </section>
            <div class="form-stack">
                <section class="card card__body">
                    <x-admin.image :url="$certificate->imageUrl()" label="Gambar Sertifikat" :required="! $editing" :removable="false" help="JPG, PNG, atau WebP (scan/foto dokumen). Maks. 5 MB." />
                </section>
                <section class="card card__body fields">
                    <x-admin.toggle name="is_published" label="Tampilkan di website" help="Sertifikat draft tidak terlihat oleh pengunjung." :checked="$certificate->is_published" />
                    <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$certificate->sort_order ?? 0" />
                </section>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.certificates.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan</button>
        </div>
    </form>
</x-layouts.admin>
