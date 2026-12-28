<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-bold leading-tight text-knoll-charcoal">Kelola Promosi</h2>
            <a href="{{ route('admin.promotions.create') }}" class="knoll-btn-primary text-xs">Tambah Promo Baru</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <div class="knoll-card overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-knoll-charcoal/15 bg-knoll-lavender/50 text-xs font-bold text-knoll-charcoal">
                        <tr>
                            <th class="p-4">Kode</th>
                            <th class="p-4">Promo</th>
                            <th class="p-4">Nilai</th>
                            <th class="p-4">Layanan</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-knoll-charcoal/10">
                        @forelse ($promotions as $promo)
                            <tr>
                                <td class="p-4 font-mono text-xs font-bold text-knoll-charcoal">{{ $promo->code }}</td>
                                <td class="p-4">
                                    <p class="font-bold text-knoll-charcoal">{{ $promo->title }}</p>
                                    <p class="text-xs text-knoll-ink">{{ $promo->description }}</p>
                                </td>
                                <td class="p-4 font-mono text-xs font-bold text-knoll-charcoal">{{ $promo->formattedValue() }}</td>
                                <td class="p-4 text-xs text-knoll-ink">{{ $promo->appliesToLabel() }}</td>
                                <td class="p-4">
                                    @if ($promo->is_active)
                                        <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-mint px-2.5 py-1 text-xs font-bold text-knoll-charcoal">Aktif</span>
                                    @else
                                        <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blush-soft px-2.5 py-1 text-xs font-bold text-knoll-ink">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <a href="{{ route('admin.promotions.edit', $promo) }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Edit</a>
                                        <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}" onsubmit="return confirm('Hapus promo ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-red-700 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-sm text-knoll-ink">
                                    Belum ada promo. Klik "Tambah Promo Baru" untuk mulai menampilkan penawaran di halaman utama.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $promotions->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
