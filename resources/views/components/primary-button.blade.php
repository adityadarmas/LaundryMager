<button {{ $attributes->merge(['type' => 'submit', 'class' => 'knoll-btn-primary text-xs']) }}>
    {{ $slot }}
</button>
