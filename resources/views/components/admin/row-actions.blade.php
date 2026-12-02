{{-- Edit + delete (with confirmation) buttons for a table row. --}}
@props(['edit', 'delete', 'label'])
<div class="actions">
    <a href="{{ $edit }}" class="btn btn--light btn--sm"><x-icon name="edit" /> Edit</a>
    <form method="post" action="{{ $delete }}" data-confirm="Hapus &quot;{{ $label }}&quot;? Tindakan ini tidak dapat dibatalkan.">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn--danger btn--sm btn--icon" aria-label="Hapus {{ $label }}"><x-icon name="trash" /></button>
    </form>
</div>
