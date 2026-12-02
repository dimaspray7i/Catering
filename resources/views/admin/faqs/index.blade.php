<x-layouts.admin title="FAQ">
    <div class="page-head">
        <div>
            <h1>FAQ</h1>
            <p>Pertanyaan umum tampil sebagai accordion di beranda dan halaman Kontak, sesuai urutan.</p>
        </div>
        <a href="{{ route('admin.faqs.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah FAQ</a>
    </div>

    <div class="card">
        @if ($faqs->isNotEmpty())
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Urutan</th><th>Pertanyaan & Jawaban</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($faqs as $faq)
                            <tr>
                                <td>{{ $faq->sort_order }}</td>
                                <td><div class="cell-title">{{ $faq->question }}</div><div class="cell-sub">{{ \Illuminate\Support\Str::limit($faq->answer, 110) }}</div></td>
                                <td><span @class(['badge', 'badge--on' => $faq->is_published, 'badge--off' => ! $faq->is_published])>{{ $faq->is_published ? 'Tampil' : 'Disembunyikan' }}</span></td>
                                <td><x-admin.row-actions :edit="route('admin.faqs.edit', $faq)" :delete="route('admin.faqs.destroy', $faq)" :label="\Illuminate\Support\Str::limit($faq->question, 40)" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty"><x-icon name="message" /><p>Belum ada FAQ. Contoh topik: cara pemesanan, area & jadwal pengiriman, pembayaran, perubahan menu.</p>
                <a href="{{ route('admin.faqs.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah FAQ</a></div>
        @endif
    </div>
</x-layouts.admin>
