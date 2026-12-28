@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-knoll-charcoal/20 bg-knoll-mint px-4 py-3 text-sm font-bold text-knoll-charcoal']) }} role="status">
        {{ $status }}
    </div>
@endif
