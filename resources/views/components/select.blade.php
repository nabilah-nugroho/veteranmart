@props(['options', 'selected' => null])
<select {{ $attributes->class(['vm-input']) }}>
    @foreach ($options as $value => $label)
        <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ $label }}</option>
    @endforeach
</select>
