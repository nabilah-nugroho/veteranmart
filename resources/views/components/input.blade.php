@props([
    'name',
    'label' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
])

<div>
    @if ($label)
        <label for="{{ $name }}" class="vm-label">{{ $label }}</label>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        @required($required)
        {{ $attributes->merge(['class' => 'vm-input']) }}
    >

    @error($name)
        <p class="vm-form-error">{{ $message }}</p>
    @enderror
</div>
