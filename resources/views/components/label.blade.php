@props(['value', 'for' => null])

<label for="{{ $for }}" {{ $attributes->merge(['class' => 'block font-medium text-sm text-white']) }}>
    {{ $value ?? $slot }}
</label>
