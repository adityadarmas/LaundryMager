<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-black text-knoll-charcoal">Tambah Karyawan Baru</h1>
    </x-slot>

    <div class="mx-auto max-w-3xl px-6 py-8">
        <div class="knoll-card p-6">
            @if ($branches->isEmpty())
                <div class="rounded-xl border border-dashed border-knoll-charcoal/25 bg-knoll-blush-soft p-6 text-center">
                    <p class="text-sm font-bold text-knoll-charcoal">Belum ada cabang aktif</p>
                    <p class="mt-1 text-xs text-knoll-ink">Tambahkan cabang terlebih dahulu sebelum mendaftarkan karyawan atau kurir.</p>
                    <a href="{{ route('branches.create') }}" class="knoll-btn-primary mt-4 text-xs">Tambah Cabang</a>
                </div>
            @else
                <form method="POST" action="{{ route('owner.employees.store') }}">
                    @include('owner.employees._form')
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
