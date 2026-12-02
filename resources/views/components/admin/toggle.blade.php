@props(['name', 'label', 'checked' => false, 'help' => null])
<label class="toggle">
    <input type="hidden" name="{{ $name }}" value="0">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked))>
    <span class="toggle__ui" aria-hidden="true"></span>
    <span><strong>{{ $label }}</strong>@if ($help)<small>{{ $help }}</small>@endif</span>
</label>
