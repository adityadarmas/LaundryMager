<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight text-knoll-charcoal">Tambah Promo Baru</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="knoll-card p-6">
                <form method="POST" action="{{ route('admin.promotions.store') }}">
                    @include('admin.promotions._form')
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
