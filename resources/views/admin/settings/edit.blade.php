<x-layouts.admin title="Konten Website">
    <div class="page-head">
        <div>
            <h1>Konten Website</h1>
            <p>Ubah teks, gambar, kontak, dan SEO tanpa mengubah kode. Kosongkan kolom untuk menyembunyikan bagian terkait.</p>
        </div>
    </div>

    <nav class="tabs" aria-label="Kelompok konten">
        @foreach ($groups as $key => $definition)
            <a href="{{ route('admin.settings.edit', $key) }}" @class(['is-active' => $key === $group])>{{ $definition['title'] }}</a>
        @endforeach
    </nav>

    <form method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update', $group) }}">
        @csrf
        @method('PUT')
        <section class="card card__body fields settings-grid">
            @foreach ($fields as $key => $field)
                @php
                    $help = $field['help'];
                    if ($field['type'] === 'lines') { $help = $help ?: 'Satu poin per baris.'; }
                    if ($field['type'] === 'pairs') { $help = $help ?: 'Format per baris: Judul | Keterangan'; }
                @endphp
                @switch($field['type'])
                    @case('image')
                        <div class="field">
                            <x-admin.image :name="$key" :label="$field['label']" :url="filled($values[$key] ?? null) ? asset('uploads/'.$values[$key]) : null" :help="$help ?: 'JPG, PNG, atau WebP. Maks. 5 MB.'" />
                            @if (\App\Http\Requests\Admin\SettingRequest::allowsLibrary($key))
                                <x-admin.media-picker :name="$key.'_library'" :current="$values[$key] ?? null" />
                            @endif
                        </div>
                        @break
                    @case('textarea')
                    @case('lines')
                    @case('pairs')
                        <x-admin.field :name="$key" :label="$field['label']" type="textarea" :rows="$field['type'] === 'textarea' ? 4 : 6" :value="$values[$key] ?? null" :help="$help" />
                        @break
                    @case('boolean')
                        <x-admin.toggle :name="$key" :label="$field['label']" :help="$help" :checked="($values[$key] ?? '0') === '1'" />
                        @break
                    @case('color')
                        <x-admin.field :name="$key" :label="$field['label']" type="color" :value="$values[$key] ?? $field['default']" :help="$help" />
                        @break
                    @default
                        <x-admin.field :name="$key" :label="$field['label']" :type="match ($field['type']) { 'coordinates' => 'text', 'whatsapp' => 'tel', default => $field['type'] }" :value="$values[$key] ?? null" :help="$help" maxlength="{{ $field['type'] === 'text' ? 255 : 500 }}" />
                @endswitch
            @endforeach
        </section>

        <div class="form-actions">
            <a href="{{ route('home') }}" class="btn btn--light" target="_blank" rel="noopener"><x-icon name="external" /> Lihat Website</a>
            <button type="submit" class="btn btn--primary">Simpan {{ $groups[$group]['title'] }}</button>
        </div>
    </form>
</x-layouts.admin>
