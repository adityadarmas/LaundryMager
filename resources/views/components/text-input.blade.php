@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'knoll-input disabled:bg-knoll-blush-soft/40 disabled:text-knoll-ink']) }}>
