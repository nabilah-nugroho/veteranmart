@props([
    'id' => 'meeting_point_id',
    'name' => 'meeting_point_id',
    'label' => 'Titik Pertemuan (Meeting Point)',
])

<div class="tx-field" {{ $attributes }}>
    <label for="{{ $id }}" class="vm-label !mb-0">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}" class="vm-input">
        <option value="">-- Pilih Meeting Point --</option>
    </select>
    <p id="{{ $id }}-error" class="vm-form-error tx-hidden"></p>
</div>