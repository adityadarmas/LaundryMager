<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold leading-tight text-knoll-charcoal">Pesan Masuk &amp; Permintaan Jemput</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex flex-col gap-4">
                @forelse ($messages as $msg)
                    <article class="knoll-card p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <p class="text-base font-bold text-knoll-charcoal">
                                    {{ $msg->name }}
                                    <span class="ml-2 font-mono text-xs font-normal text-knoll-ink">{{ $msg->phone }}</span>
                                </p>
                                <p class="mt-0.5 text-xs text-knoll-ink">
                                    {{ $msg->created_at->format('d/m/Y H:i') }}
                                    @if ($msg->service_type)
                                        | Layanan: {{ ucfirst($msg->service_type) }}
                                    @endif
                                    @if ($msg->estimated_distance_km !== null)
                                        | Jarak: {{ number_format($msg->estimated_distance_km, 1, ',', '.') }} km
                                    @endif
                                    @if ($msg->estimated_total !== null)
                                        | Est.: Rp {{ number_format($msg->estimated_total, 0, ',', '.') }}
                                    @endif
                                </p>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('branch.orders.create', ['contact_message_id' => $msg->id]) }}" class="knoll-btn-primary px-3 py-1.5 text-xs">Buat Pesanan</a>
                                @if ($msg->is_read)
                                    <span class="rounded-lg border border-knoll-charcoal/15 bg-knoll-lavender px-2.5 py-1 text-xs font-bold text-knoll-ink">Sudah dibaca</span>
                                @else
                                    <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="knoll-btn-secondary bg-knoll-mint px-3 py-1.5 text-xs">Tandai dibaca</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1.5 text-xs font-bold text-red-700 hover:underline">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <p class="mt-3 whitespace-pre-line rounded-xl border border-knoll-charcoal/10 bg-knoll-blush-soft/50 p-3 text-sm text-knoll-charcoal">{{ $msg->message }}</p>
                    </article>
                @empty
                    <div class="knoll-card p-8 text-center text-sm text-knoll-ink">
                        Belum ada pesan masuk dari form kontak landing page.
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $messages->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
