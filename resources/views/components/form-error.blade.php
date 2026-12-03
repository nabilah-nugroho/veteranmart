@props(['name'])

@error($name)
    <p class="vm-form-error">{{ $message }}</p>
@enderror
