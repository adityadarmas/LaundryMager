<button {{ $attributes->merge(['type' => 'button', 'class' => 'knoll-btn-secondary bg-white text-xs disabled:opacity-50']) }}>
    {{ $slot }}
</button>
