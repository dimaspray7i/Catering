<x-layouts.admin title="Promo">
    <div class="page-head">
        <div>
            <h1>Promo</h1>
            <p>Banner promo tampil di beranda selama statusnya aktif dan masih dalam periode. Promo tanpa periode tampil terus selama aktif.</p>
        </div>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Promo</a>
    </div>

    <div class="card">
        @if ($promotions->isNotEmpty())
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Gambar</th><th>Promo</th><th>Periode</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($promotions as $promotion)
                            @php $status = $promotion->status(); @endphp
                            <tr>
                                <td class="col-thumb"><x-admin.thumb :url="$promotion->imageUrl()" /></td>
                                <td><div class="cell-title">{{ $promotion->title }} @if ($promotion->badge)<span class="badge badge--accent">{{ $promotion->badge }}</span>@endif</div>
                                    <div class="cell-sub">{{ \Illuminate\Support\Str::limit($promotion->description, 80) ?: '–' }}</div></td>
                                <td class="cell-sub">{{ $promotion->periodLabel() ?? 'Tanpa batas waktu' }}</td>
                                <td>{{ $promotion->sort_order }}</td>
                                <td><span @class(['badge', 'badge--on' => $status === 'Aktif', 'badge--accent' => $status === 'Terjadwal', 'badge--off' => in_array($status, ['Nonaktif', 'Berakhir'])])>{{ $status }}</span></td>
                                <td><x-admin.row-actions :edit="route('admin.promotions.edit', $promotion)" :delete="route('admin.promotions.destroy', $promotion)" :label="$promotion->title" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty"><x-icon name="tag" /><p>Belum ada promo. Tambahkan promo hanya untuk penawaran yang benar-benar berlaku.</p>
                <a href="{{ route('admin.promotions.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Promo</a></div>
        @endif
    </div>
    {{ $promotions->links() }}
</x-layouts.admin>
