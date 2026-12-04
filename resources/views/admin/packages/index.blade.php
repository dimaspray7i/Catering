<x-layouts.admin title="Paket Catering">
    <div class="page-head">
        <div>
            <h1>Paket Catering</h1>
            <p>Atur Paket A, B, C dan paket lainnya. Urutan menentukan posisi di website dan tabel perbandingan.</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Paket</a>
    </div>

    <div class="card">
        @if ($packages->isNotEmpty())
            <div class="table-wrap">
                <table class="table table--packages">
                    <thead>
                        <tr><th>Foto</th><th>Paket</th><th>Harga</th><th>Protein</th><th>Sayur · Karbo · Buah</th><th>Pengiriman</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr>
                                <td class="col-thumb" data-label="Foto"><x-admin.thumb :url="$package->imageUrl()" /></td>
                                <td class="col-name" data-label="Paket">
                                    <div class="cell-title">{{ $package->name }} @if ($package->is_highlighted)<span class="badge badge--accent">Unggulan</span>@endif</div>
                                    @if ($package->admin_note)<div class="cell-note" title="{{ $package->admin_note }}"><x-icon name="message" /> Ada catatan internal</div>@endif
                                    <div class="cell-sub">
                                        Urutan {{ $package->sort_order }}
                                        @if ($package->items_count) · {{ $package->items_count }} isi @endif
                                        @if ($package->menus_count) · {{ $package->menus_count }} menu @endif
                                    </div>
                                </td>
                                <td class="nowrap" data-label="Harga">
                                    @if ($package->price !== null)
                                        <strong>{{ \App\Support\Text::rupiah($package->price) }}</strong>@if ($package->price_unit) <span class="cell-sub">/ {{ $package->price_unit }}</span>@endif
                                    @else
                                        <span class="cell-empty">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="col-protein" data-label="Protein">
                                    @php $proteins = $package->proteinList(); @endphp
                                    @if ($proteins)
                                        <ul class="mini-chips" title="{{ implode(', ', $proteins) }}">
                                            @foreach (array_slice($proteins, 0, 4) as $protein)<li>{{ $protein }}</li>@endforeach
                                            @if (count($proteins) > 4)<li class="mini-chips__more">+{{ count($proteins) - 4 }}</li>@endif
                                        </ul>
                                    @else
                                        <span class="cell-empty">Belum diisi</span>
                                    @endif
                                </td>
                                <td data-label="Komposisi">
                                    <dl class="mini-spec">
                                        @foreach (['Sayur' => $package->vegetableLabel(), 'Karbo' => $package->carb_info, 'Buah' => $package->fruit_info] as $label => $value)
                                            <div><dt>{{ $label }}</dt><dd>@if (filled($value)){{ \Illuminate\Support\Str::limit($value, 60) }}@else<span class="cell-empty">Belum diisi</span>@endif</dd></div>
                                        @endforeach
                                    </dl>
                                </td>
                                <td class="cell-clamp" data-label="Pengiriman">
                                    @if (filled($package->delivery_info))
                                        <span title="{{ $package->delivery_info }}">{{ $package->delivery_info }}</span>
                                    @else
                                        <span class="cell-empty">Belum diisi</span>
                                    @endif
                                </td>
                                <td data-label="Status"><span @class(['badge', 'badge--on' => $package->is_published, 'badge--off' => ! $package->is_published])>{{ $package->is_published ? 'Dipublikasi' : 'Draft' }}</span></td>
                                <td class="col-actions"><x-admin.row-actions :edit="route('admin.packages.edit', $package)" :delete="route('admin.packages.destroy', $package)" :label="$package->name" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty">
                <x-icon name="box" />
                <p>Belum ada paket. Tambahkan Paket A, B, dan C sesuai penawaran bisnis Anda.</p>
                <a href="{{ route('admin.packages.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Paket</a>
            </div>
        @endif
    </div>
</x-layouts.admin>
