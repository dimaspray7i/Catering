<x-layouts.admin title="Kategori Menu">
    <div class="page-head">
        <div>
            <h1>Kategori Menu</h1>
            <p>Mis. Gain Muscle, Fat Loss, Chronic Disease Meal, Daily Healthy Meals.</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Kategori</a>
    </div>

    <div class="card">
        @if ($categories->isNotEmpty())
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Foto</th><th>Kategori</th><th>Jumlah Menu</th><th>Urutan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="col-thumb"><x-admin.thumb :url="$category->imageUrl()" /></td>
                                <td><div class="cell-title">{{ $category->name }}</div><div class="cell-sub">/menu/kategori/{{ $category->slug }}</div></td>
                                <td><a href="{{ route('admin.menus.index', ['category' => $category->id]) }}">{{ $category->menus_count }} menu</a></td>
                                <td>{{ $category->sort_order }}</td>
                                <td><span @class(['badge', 'badge--on' => $category->is_active, 'badge--off' => ! $category->is_active])>{{ $category->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td><x-admin.row-actions :edit="route('admin.categories.edit', $category)" :delete="route('admin.categories.destroy', $category)" :label="$category->name" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="cell-sub table-note">Kategori yang masih memiliki menu tidak dapat dihapus. Pindahkan atau hapus menunya terlebih dahulu, atau nonaktifkan kategori.</p>
        @else
            <div class="empty"><x-icon name="tag" /><p>Belum ada kategori.</p>
                <a href="{{ route('admin.categories.create') }}" class="btn btn--primary"><x-icon name="plus" /> Tambah Kategori</a></div>
        @endif
    </div>
</x-layouts.admin>
