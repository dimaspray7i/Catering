{{-- Generic form field: input, textarea, select. --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'help' => null, 'required' => false, 'rows' => 4, 'options' => [], 'prefix' => null, 'placeholder' => null])
@php
    $id = 'f_'.str_replace(['[', ']', '.'], '_', $name);
    $current = old($name, $value);
@endphp
<div @class(['field', 'has-error' => $errors->has($name)])>
    <label for="{{ $id }}">{{ $label }}@if ($required) <span class="req">*</span>@endif</label>

    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @required($required) {{ $attributes }}>
            {{ $slot }}
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @elseif ($prefix)
        <div class="input-prefix">
            <span>{{ $prefix }}</span>
            <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $current }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes }}>
        </div>
    @else
        <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ $current }}" placeholder="{{ $placeholder }}" @required($required) {{ $attributes }}>
    @endif

    @if ($help)<div class="help">{{ $help }}</div>@endif
    @error($name)<div class="error">{{ $message }}</div>@enderror
</div>
