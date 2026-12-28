<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="font-mono text-xs text-knoll-ink">Owner · Manajemen Cabang</p>
            <h1 class="mt-0.5 text-xl font-black text-knoll-charcoal">Edit Cabang: {{ $branch->name }}</h1>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl px-6 py-8">
        <div class="knoll-card p-6 sm:p-8">
            <form method="POST" action="{{ route('branches.update', $branch) }}">
                @method('PUT')
                @include('branches._form')
            </form>
        </div>
    </div>
</x-app-layout>
