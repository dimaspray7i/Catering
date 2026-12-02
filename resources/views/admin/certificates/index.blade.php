<x-layouts.admin title="Sertifikat">
    <div class="page-head">
        <div>
            <h1>Sertifikat & Legalitas</h1>
            <p>Upload hanya dokumen resmi yang dimiliki usaha. Tampil di halaman Tentang Kami dengan fitur preview.</p>
        </div>
        <a href="{{ route('admin.certificates.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Sertifikat</a>
    </div>

    <div class="card">
        @if ($certificates->isNotEmpty())
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Gambar</th><th>Sertifikat</th><th>Terbit</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($certificates as $certificate)
                            <tr>
                                <td class="col-thumb"><a href="{{ $certificate->imageUrl() }}" target="_blank" rel="noopener"><x-admin.thumb :url="$certificate->imageUrl()" /></a></td>
                                <td><div class="cell-title">{{ $certificate->name }}</div><div class="cell-sub">{{ $certificate->issuer ?: '–' }}</div></td>
                                <td>{{ $certificate->issued_at?->format('d/m/Y') ?? ($certificate->year ?: '–') }}</td>
                                <td><span @class(['badge', 'badge--on' => $certificate->is_published, 'badge--off' => ! $certificate->is_published])>{{ $certificate->is_published ? 'Dipublikasi' : 'Draft' }}</span></td>
                                <td><x-admin.row-actions :edit="route('admin.certificates.edit', $certificate)" :delete="route('admin.certificates.destroy', $certificate)" :label="$certificate->name" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty"><x-icon name="award" /><p>Belum ada sertifikat.</p></div>
        @endif
    </div>
</x-layouts.admin>
