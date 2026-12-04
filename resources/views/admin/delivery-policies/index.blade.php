<x-layouts.admin title="Kebijakan Ongkir">
    <div class="page-head">
        <div>
            <h1>Kebijakan Ongkir</h1>
            <p>Ketentuan aktif tampil di beranda, halaman paket, dan detail paket. Website tidak menghitung ongkir otomatis; biaya final dikonfirmasi lewat WhatsApp.</p>
        </div>
        <a href="{{ route('admin.delivery-policies.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Kebijakan</a>
    </div>

    @if ($policies->contains('is_confirmed', false))
        <div class="notice">
            <x-icon name="message" />
            <p><strong>{{ $policies->where('is_confirmed', false)->count() }} kebijakan belum dikonfirmasi pemilik.</strong> Di website, kebijakan ini diberi keterangan "detail dikonfirmasi saat pemesanan". Setelah dikonfirmasi, aktifkan "Sudah dikonfirmasi" di form edit.</p>
        </div>
    @endif

    <div class="card">
        @if ($policies->isNotEmpty())
            <div class="table-wrap">
                <table class="table table--policies">
                    <thead><tr><th>Urutan</th><th>Kebijakan</th><th>Ketentuan</th><th>Ongkir</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($policies as $policy)
                            <tr>
                                <td data-label="Urutan">{{ $policy->sort_order }}</td>
                                <td data-label="Kebijakan">
                                    <div class="cell-title">{{ $policy->name }}</div>
                                    @if ($policy->description)<div class="cell-sub">{{ \Illuminate\Support\Str::limit($policy->description, 120) }}</div>@endif
                                    @if ($policy->admin_note)<div class="cell-note"><x-icon name="message" /> {{ \Illuminate\Support\Str::limit($policy->admin_note, 140) }}</div>@endif
                                </td>
                                <td data-label="Ketentuan">
                                    @if ($conditions = $policy->conditions())
                                        <ul class="mini-chips">@foreach ($conditions as $condition)<li>{{ $condition }}</li>@endforeach</ul>
                                    @else
                                        <span class="cell-empty">Umum</span>
                                    @endif
                                </td>
                                <td data-label="Ongkir" class="nowrap"><strong>{{ $policy->feeLabel() }}</strong></td>
                                <td data-label="Status">
                                    <span @class(['badge', 'badge--on' => $policy->is_active, 'badge--off' => ! $policy->is_active])>{{ $policy->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    <span @class(['badge', 'badge--accent' => $policy->is_confirmed, 'badge--warn' => ! $policy->is_confirmed])>{{ $policy->is_confirmed ? 'Dikonfirmasi' : 'Perlu konfirmasi' }}</span>
                                </td>
                                <td class="col-actions"><x-admin.row-actions :edit="route('admin.delivery-policies.edit', $policy)" :delete="route('admin.delivery-policies.destroy', $policy)" :label="$policy->name" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty"><x-icon name="truck" /><p>Belum ada kebijakan ongkir. Tambahkan ketentuan gratis ongkir, batas jarak, dan biaya tambahan sesuai keputusan bisnis.</p>
                <a href="{{ route('admin.delivery-policies.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Kebijakan</a></div>
        @endif
    </div>
</x-layouts.admin>
