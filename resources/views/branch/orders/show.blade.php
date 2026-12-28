<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-mono text-xs font-medium text-knoll-ink">DETAIL PESANAN / {{ $order->branch?->name }}</p>
                <h1 class="mt-0.5 flex flex-wrap items-center gap-3 text-2xl font-black text-knoll-charcoal">
                    <span class="font-mono">{{ $order->order_code }}</span>
                    <span class="rounded-lg border px-2.5 py-1 text-xs font-bold {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener noreferrer" class="knoll-btn-secondary bg-white text-xs">
                    Cetak Nota / WA
                </a>
                <a href="{{ route('branch.orders.index') }}" class="knoll-btn-secondary bg-white text-xs">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-[1280px] grid-cols-1 gap-6 px-6 py-8 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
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

            <section class="knoll-card p-6">
                <h2 class="text-base font-black text-knoll-charcoal">Data Pelanggan &amp; Lokasi</h2>
                <dl class="mt-4 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">Nama</dt>
                        <dd class="font-bold text-knoll-charcoal">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">No. Telepon / WA</dt>
                        <dd class="font-mono font-bold text-knoll-charcoal">{{ $order->customer_phone }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-bold text-knoll-ink">Alamat Penjemputan</dt>
                        <dd class="text-knoll-charcoal">{{ $order->pickup_address }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">Layanan</dt>
                        <dd class="font-bold text-knoll-charcoal">{{ $order->serviceLabel() }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">Jarak / Batas Jemput</dt>
                        <dd class="font-mono text-knoll-charcoal">{{ number_format($order->distance_km, 1, ',', '.') }} km / maks. {{ $order->pickup_deadline_minutes }} menit</dd>
                    </div>
                </dl>
            </section>

            <section class="knoll-card p-6">
                <h2 class="text-base font-black text-knoll-charcoal">Rincian Estimasi &amp; Hasil Ukur Ulang Kurir</h2>
                <dl class="mt-4 space-y-2 text-sm">
                    <div class="flex justify-between gap-2 border-b border-knoll-charcoal/10 pb-2">
                        <dt class="text-knoll-ink">Tarif snapshot (Baju / Karpet)</dt>
                        <dd class="font-mono text-xs font-bold text-knoll-charcoal">
                            Rp {{ number_format($order->price_per_kg, 0, ',', '.') }}/kg | Rp {{ rtrim(rtrim(number_format($order->price_per_cm2, 4, ',', '.'), '0'), ',') }}/cm2
                        </dd>
                    </div>
                    <div class="flex justify-between gap-2 border-b border-knoll-charcoal/10 pb-2">
                        <dt class="text-knoll-ink">Hasil ukur baju</dt>
                        <dd class="font-mono font-bold text-knoll-charcoal">{{ number_format($order->actual_weight_kg, 2, ',', '.') }} kg</dd>
                    </div>
                    <div class="flex justify-between gap-2 border-b border-knoll-charcoal/10 pb-2">
                        <dt class="text-knoll-ink">Hasil ukur karpet</dt>
                        <dd class="font-mono font-bold text-knoll-charcoal">{{ number_format($order->actual_area_cm2, 0, ',', '.') }} cm2</dd>
                    </div>
                    <div class="flex justify-between gap-2 border-b border-knoll-charcoal/10 pb-2">
                        <dt class="text-knoll-ink">Ongkir jemput-antar</dt>
                        <dd class="font-mono font-bold text-knoll-charcoal">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 pt-2 text-base">
                        <dt class="font-black text-knoll-charcoal">{{ $order->measured_at ? 'Total Nota Aktual' : 'Total Estimasi Awal' }}</dt>
                        <dd class="font-mono font-bold text-knoll-charcoal">Rp {{ number_format($order->finalAmount(), 0, ',', '.') }}</dd>
                    </div>
                </dl>

                @if ($order->measurement_notes)
                    <p class="mt-3 rounded-lg bg-knoll-lavender/40 p-3 text-xs text-knoll-charcoal">Catatan ukur: {{ $order->measurement_notes }}</p>
                @endif
                @if ($order->received_by_name)
                    <p class="mt-3 rounded-lg bg-knoll-mint p-3 text-xs font-bold text-knoll-charcoal">
                        Diterima pelanggan: {{ $order->received_by_name }} ({{ $order->delivered_at?->format('d/m/Y H:i') }})
                    </p>
                @endif
            </section>
        </div>

        <div class="space-y-6 lg:col-span-5">
            {{-- Pilih / Ganti Kurir --}}
            @if (! in_array($order->status, ['selesai', 'dibatalkan'], true))
                <section class="knoll-card p-6">
                    <h2 class="text-base font-black text-knoll-charcoal">Pilih / Tugaskan Kurir</h2>
                    <p class="mt-1 text-xs text-knoll-ink">
                        Kurir saat ini: <strong class="text-knoll-charcoal">{{ $order->courier?->name ?? 'Belum dipilih' }}</strong>
                    </p>
                    <form method="POST" action="{{ route('branch.orders.assign', $order) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <select name="assigned_courier_id" required class="knoll-input">
                            <option value="">Pilih kurir cabang...</option>
                            @foreach ($couriers as $courier)
                                <option value="{{ $courier->id }}" @selected($order->assigned_courier_id === $courier->id)>{{ $courier->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="knoll-btn-primary w-full text-xs">Tugaskan &amp; Kirim Notifikasi</button>
                    </form>
                </section>
            @endif

            {{-- Kontrol Perubahan Status oleh Admin Cabang --}}
            <section class="knoll-card space-y-3 p-6">
                <h2 class="text-base font-black text-knoll-charcoal">Kontrol Status Cucian</h2>

                @if (in_array($order->status, ['diproses', 'dijemput_kurir'], true))
                    <form method="POST" action="{{ route('branch.orders.ready', $order) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="knoll-btn-primary w-full bg-knoll-mint text-xs">
                            Ubah Status: Cucian Selesai
                        </button>
                    </form>
                @endif

                @if ($order->status === 'selesai_cuci')
                    <form method="POST" action="{{ route('branch.orders.dispatch', $order) }}" class="space-y-3">
                        @csrf
                        @method('PATCH')
                        <label for="dispatch_courier" class="knoll-label">Kurir Pengantar</label>
                        <select id="dispatch_courier" name="assigned_courier_id" class="knoll-input">
                            <option value="">Pakai kurir sebelumnya / notifikasi cabang</option>
                            @foreach ($couriers as $courier)
                                <option value="{{ $courier->id }}" @selected($order->assigned_courier_id === $courier->id)>{{ $courier->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="knoll-btn-primary w-full text-xs">
                            Ubah Status: Diantar Kurir
                        </button>
                    </form>
                @endif

                @if ($order->status === 'diantar_kurir')
                    <p class="rounded-lg border border-knoll-charcoal/15 bg-knoll-blue/40 p-3 text-xs text-knoll-charcoal">
                        Cucian sedang diantar kurir. Menunggu kurir menekan <strong>Selesaikan Pesanan</strong> setelah diterima pelanggan.
                    </p>
                @endif

                @if (! in_array($order->status, ['selesai', 'dibatalkan'], true))
                    <form method="POST" action="{{ route('branch.orders.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="knoll-btn-secondary w-full border-red-300 bg-white text-xs text-red-700 hover:bg-red-50">
                            Batalkan Pesanan
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
