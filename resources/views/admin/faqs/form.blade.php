@php $editing = $faq->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit FAQ' : 'Tambah FAQ'">
    <div class="page-head">
        <h1>{{ $editing ? 'Edit FAQ' : 'Tambah FAQ' }}</h1>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn--light">Kembali</a>
    </div>

    <form method="post" action="{{ $editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="form-grid">
            <section class="card card__body fields">
                <x-admin.field name="question" label="Pertanyaan" :value="$faq->question" required maxlength="255" placeholder="Contoh: Bagaimana cara memesan catering?" />
                <x-admin.field name="answer" label="Jawaban" type="textarea" rows="7" :value="$faq->answer" required maxlength="5000" help="Pisahkan paragraf dengan baris kosong. Tulis hanya informasi yang sesuai ketentuan bisnis." />
            </section>
            <section class="card card__body fields">
                <x-admin.toggle name="is_published" label="Tampilkan di website" :checked="$faq->is_published" />
                <x-admin.field name="sort_order" label="Urutan Tampil" type="number" min="0" :value="$faq->sort_order ?? 0" help="Angka kecil tampil lebih dulu." />
            </section>
        </div>
        <div class="form-actions">
            <a href="{{ route('admin.faqs.index') }}" class="btn btn--light">Batal</a>
            <button type="submit" class="btn btn--primary">Simpan FAQ</button>
        </div>
    </form>
</x-layouts.admin>
