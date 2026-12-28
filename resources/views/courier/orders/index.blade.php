<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold text-knoll-ink">Role kurir · Penjemputan &amp; pengantaran</p>
            <h1 class="mt-0.5 text-2xl font-black text-knoll-charcoal">Tugas &amp; Notifikasi Kurir</h1>
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1280px] space-y-8 px-6 py-8">
        @if (session('success'))
            <div class="rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Notifikasi Belum Dibaca --}}
        @if ($unreadNotifications->isNotEmpty())
            <section class="knoll-card border-knoll-charcoal/30 bg-knoll-blush-soft p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-black text-knoll-charcoal">Notifikasi Baru ({{ $unreadNotifications->count() }})</h2>
                    <form method="POST" action="{{ route('courier.notifications.read-all') }}">
                        @csrf
                        <button type="submit" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Tandai semua dibaca</button>
                    </form>
                </div>
                <ul class="mt-3 space-y-2.5">
                    @foreach ($unreadNotifications as $notif)
                        <li class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-knoll-charcoal/15 bg-knoll-paper p-3.5">
                            <div>
                                <p class="text-sm font-bold text-knoll-charcoal">{{ $notif->title }}</p>
                                <p class="mt-0.5 text-xs text-knoll-ink">{{ $notif->message }}</p>
                            </div>
                            <form method="POST" action="{{ route('courier.notifications.read', $notif) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="knoll-btn-primary px-4 py-2 text-xs">Buka Pesanan</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- Pesanan Tersedia untuk Dijemput --}}
        <section>
            <h2 class="mb-3 text-lg font-black text-knoll-charcoal">Pesanan Menunggu Penjemputan</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @forelse ($availableOrders as $order)
                    <article class="knoll-card flex flex-col justify-between gap-4 p-5">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-mono text-xs font-bold text-knoll-charcoal">{{ $order->order_code }}</span>
                                <span class="rounded-lg border px-2 py-0.5 text-xs font-bold {{ $order->statusBadgeClasses() }}">
                                    Maks. {{ $order->pickup_deadline_minutes }} mnt
                                </span>
                            </div>
                            <h3 class="mt-2 text-base font-black text-knoll-charcoal">{{ $order->customer_name }}</h3>
                            <p class="mt-1 text-xs text-knoll-ink">{{ $order->pickup_address }}</p>
                            <p class="mt-2 font-mono text-xs text-knoll-charcoal">
                                {{ $order->serviceLabel() }} | {{ number_format($order->distance_km, 1, ',', '.') }} km
                            </p>
                        </div>

                        <form method="POST" action="{{ route('courier.orders.accept', $order) }}">
                            @csrf
                            <button type="submit" class="knoll-btn-primary w-full text-xs">Terima &amp; Jemput Pesanan</button>
                        </form>
                    </article>
                @empty
                    <div class="knoll-card p-6 text-center text-sm text-knoll-ink md:col-span-2">
                        Tidak ada pesanan baru yang menunggu kurir di cabang Anda saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Tugas Aktif Kurir --}}
        <section>
            <h2 class="mb-3 text-lg font-black text-knoll-charcoal">Tugas Aktif Anda</h2>
            <div class="knoll-card divide-y divide-knoll-charcoal/10">
                @forelse ($activeOrders as $order)
                    <article class="flex flex-wrap items-center justify-between gap-3 p-5">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-bold text-knoll-charcoal">{{ $order->order_code }}</span>
                                <span class="rounded-lg border px-2.5 py-0.5 text-xs font-bold {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                                @if ($order->isPickupOverdue())
                                    <span class="rounded-lg border border-red-300 bg-red-50 px-2 py-0.5 text-xs font-bold text-red-800">Lewat batas waktu</span>
                                @endif
                            </div>
                            <p class="mt-1 text-sm font-bold text-knoll-charcoal">{{ $order->customer_name }} <span class="font-mono text-xs font-normal text-knoll-ink">{{ $order->customer_phone }}</span></p>
                            <p class="text-xs text-knoll-ink">{{ $order->pickup_address }}</p>
                        </div>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener noreferrer" class="knoll-btn-secondary bg-white px-3.5 py-2 text-xs">Nota</a>
                            <a href="{{ route('courier.orders.show', $order) }}" class="knoll-btn-primary px-4 py-2 text-xs">Kelola</a>
                        </div>
                    </article>
                @empty
                    <p class="p-6 text-center text-sm text-knoll-ink">Belum ada tugas penjemputan atau pengantaran aktif.</p>
                @endforelse
            </div>
        </section>

        {{-- Riwayat Selesai --}}
        @if ($completedOrders->isNotEmpty())
            <section>
                <h2 class="mb-3 text-base font-black text-knoll-charcoal">Riwayat Selesai Terbaru</h2>
                <div class="knoll-card overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-knoll-charcoal/15 bg-knoll-mint-soft">
                            <tr>
                                <th class="p-3">Order</th>
                                <th class="p-3">Pelanggan</th>
                                <th class="p-3">Diterima Oleh</th>
                                <th class="p-3">Total</th>
                                <th class="p-3">Nota</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-knoll-charcoal/10">
                            @foreach ($completedOrders as $done)
                                <tr>
                                    <td class="p-3 font-mono font-bold">{{ $done->order_code }}</td>
                                    <td class="p-3">{{ $done->customer_name }}</td>
                                    <td class="p-3">{{ $done->received_by_name ?? '-' }}</td>
                                    <td class="p-3 font-mono font-bold">Rp {{ number_format($done->finalAmount(), 0, ',', '.') }}</td>
                                    <td class="p-3"><a href="{{ route('orders.receipt', $done) }}" target="_blank" rel="noopener noreferrer" class="font-bold underline">Lihat</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
