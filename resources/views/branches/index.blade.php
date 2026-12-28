<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold text-knoll-ink">Owner · Manajemen cabang</p>
                <h1 class="mt-0.5 text-2xl font-black text-knoll-charcoal">Daftar Cabang Outlet</h1>
            </div>
            <a href="{{ route('branches.create') }}" class="knoll-btn-primary text-xs">Tambah Cabang</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1280px] px-6 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="knoll-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-knoll-charcoal/15 bg-knoll-lavender/50 text-xs font-bold text-knoll-charcoal">
                    <tr>
                        <th class="p-4">Kode</th>
                        <th class="p-4">Nama Cabang</th>
                        <th class="p-4">Telepon</th>
                        <th class="p-4">Koordinat</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-knoll-charcoal/10">
                    @forelse ($branches as $branch)
                        <tr>
                            <td class="p-4 font-mono text-xs font-bold text-knoll-charcoal">{{ $branch->code }}</td>
                            <td class="p-4">
                                <p class="font-bold text-knoll-charcoal">{{ $branch->name }}</p>
                                <p class="text-xs text-knoll-ink">{{ $branch->address }}</p>
                            </td>
                            <td class="p-4 font-mono text-xs text-knoll-ink">{{ $branch->phone ?? '-' }}</td>
                            <td class="p-4 font-mono text-xs text-knoll-ink">
                                @if ($branch->latitude && $branch->longitude)
                                    {{ $branch->latitude }}, {{ $branch->longitude }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="p-4">
                                @if ($branch->is_active)
                                    <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-mint px-2.5 py-1 text-xs font-bold text-knoll-charcoal">Aktif</span>
                                @else
                                    <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blush-soft px-2.5 py-1 text-xs font-bold text-knoll-ink">Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <a href="{{ route('branches.edit', $branch) }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-sm text-knoll-ink">
                                Belum ada data cabang. Klik "Tambah Cabang" untuk menambahkan outlet Laundry Mager.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $branches->links() }}
        </div>
    </div>
</x-app-layout>
