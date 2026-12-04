{{-- "Pilih dari galeri": reuse a photo already uploaded to the gallery. The chosen gallery path is
     submitted in $name; the controller shares the file (ImageService::fromRequestOrLibrary), no copy is made. --}}
@props(['name' => 'library_image', 'current' => null])
@php
    $library = \App\Models\Gallery::ordered()->get(['id', 'title', 'category', 'image']);
    $picked = old($name, $library->contains('image', $current) ? $current : null);
@endphp
@if ($library->isNotEmpty())
    <details class="media-picker" @if ($picked || $errors->has($name)) open @endif>
        <summary><x-icon name="image" /> Pilih dari galeri <span>({{ $library->count() }} foto)</span></summary>
        <p class="help">Foto dipakai bersama tanpa diunggah ulang. Foto tetap ada di galeri, dan tidak terhapus selama masih dipakai di bagian lain.</p>
        <div class="media-picker__grid" role="radiogroup" aria-label="Foto dari galeri">
            <label class="media-picker__item media-picker__item--none">
                <input type="radio" name="{{ $name }}" value="" @checked(! $picked)>
                <span>{{ $current ? 'Tetap foto saat ini' : 'Tanpa foto galeri' }}</span>
            </label>
            @foreach ($library as $photo)
                <label class="media-picker__item" title="{{ $photo->title }}">
                    <input type="radio" name="{{ $name }}" value="{{ $photo->image }}" @checked($picked === $photo->image)>
                    <x-media :src="$photo->imageUrl()" :alt="$photo->title" ratio="1" width="120" height="120" sizes="120px" />
                    <span class="media-picker__title">{{ $photo->title }}</span>
                </label>
            @endforeach
        </div>
        @error($name)<div class="error">{{ $message }}</div>@enderror
    </details>
@endif
