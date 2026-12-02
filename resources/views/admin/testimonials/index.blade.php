<x-layouts.admin title="Testimoni">
    <div class="page-head">
        <div>
            <h1>Testimoni Pelanggan</h1>
            <p>Masukkan hanya testimoni asli dari pelanggan yang telah memberi izin publikasi.</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Testimoni</a>
    </div>

    <div class="card">
        @if ($testimonials->isNotEmpty())
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Pelanggan</th><th>Testimoni</th><th>Rating</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($testimonials as $testimonial)
                            <tr>
                                <td><div class="cell-title">{{ $testimonial->name }}</div><div class="cell-sub">{{ $testimonial->info }}</div></td>
                                <td class="cell-sub">{{ \Illuminate\Support\Str::limit($testimonial->content, 90) }}</td>
                                <td>{{ $testimonial->rating ? $testimonial->rating.'/5' : '–' }}</td>
                                <td>{{ $testimonial->sort_order }}</td>
                                <td><span @class(['badge', 'badge--on' => $testimonial->is_published, 'badge--off' => ! $testimonial->is_published])>{{ $testimonial->is_published ? 'Tampil' : 'Disembunyikan' }}</span></td>
                                <td><x-admin.row-actions :edit="route('admin.testimonials.edit', $testimonial)" :delete="route('admin.testimonials.destroy', $testimonial)" :label="'testimoni '.$testimonial->name" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty"><x-icon name="message" /><p>Belum ada testimoni.</p></div>
        @endif
    </div>
    {{ $testimonials->links() }}
</x-layouts.admin>
