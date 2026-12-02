{{-- Image upload with current preview and optional removal. --}}
@props(['name' => 'image', 'label' => 'Foto', 'url' => null, 'help' => 'JPG, PNG, atau WebP. Maks. 5 MB. Otomatis dikompres ke WebP.', 'required' => false, 'removable' => true])
<div @class(['field', 'image-field', 'has-error' => $errors->has($name)])>
    <span class="label">{{ $label }}@if ($required) <span class="req">*</span>@endif</span>
    @if ($url)
        <div class="image-field__preview"><img src="{{ $url }}" alt="{{ $label }} saat ini"></div>
    @endif
    <input type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" aria-label="{{ $label }}" @required($required && ! $url)>
    @if ($help)<div class="help">{{ $help }}</div>@endif
    @if ($url)
        <div class="help">Biarkan kosong untuk tetap memakai foto saat ini.</div>
    @endif
    @if ($url && $removable)
        <label class="image-field__remove"><input type="checkbox" name="remove_{{ $name }}" value="1"> Hapus foto ini</label>
    @endif
    @error($name)<div class="error">{{ $message }}</div>@enderror
</div>
