<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-red-300 bg-red-700 px-5 py-2.5 text-xs font-bold text-white transition duration-200 ease-out hover:bg-red-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-knoll-charcoal disabled:opacity-50']) }}>
    {{ $slot }}
</button>
