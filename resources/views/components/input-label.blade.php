@props(['value'])

<label {{ $attributes->merge(['class' => 'knoll-label']) }}>
    {{ $value ?? $slot }}
</label>
