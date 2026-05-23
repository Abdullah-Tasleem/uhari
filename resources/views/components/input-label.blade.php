@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-white my-2']) }}>
    {{ $value ?? $slot }}
</label>
