@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex min-h-[44px] w-full items-center rounded-xl border border-knoll-charcoal/20 bg-knoll-blue px-3.5 text-sm font-bold text-knoll-charcoal transition duration-150 ease-out'
            : 'flex min-h-[44px] w-full items-center rounded-xl border border-transparent px-3.5 text-sm font-medium text-knoll-ink transition duration-150 ease-out hover:bg-knoll-blush-soft hover:text-knoll-charcoal';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
