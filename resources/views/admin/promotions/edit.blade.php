<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight text-knoll-charcoal">Edit Promo: {{ $promotion->code }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="knoll-card p-6">
                <form method="POST" action="{{ route('admin.promotions.update', $promotion) }}">
                    @method('PUT')
                    @include('admin.promotions._form', ['promotion' => $promotion])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
