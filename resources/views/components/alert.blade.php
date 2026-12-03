@props([
    'type' => 'success',
    'message' => null,
])

@if ($message || $slot->isNotEmpty())
    <div {{ $attributes->merge(['class' => "vm-alert vm-alert-{$type}"]) }} role="alert">
        {{ $message ?? $slot }}
    </div>
@endif
