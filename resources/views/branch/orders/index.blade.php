<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold text-knoll-ink">Admin cabang · Kelola pesanan</p>
                <h1 class="mt-0.5 text-2xl font-black text-knoll-charcoal">Daftar Pesanan Laundry</h1>
            </div>
            <a href="{{ route('branch.orders.create') }}" class="knoll-btn-primary text-xs">Terima Pesanan Baru</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1280px] space-y-5 px-6 py-8">
        @if (session('success'))
            <div class="rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" action="{{ route('branch.orders.index') }}" class="knoll-card flex flex-wrap items-end gap-3 p-4">
            <div class="min-w-[180px] flex-1">
                <label for="filter-status" class="knoll-label">Filter Status</label>
                <select id="filter-status" name="status" class="knoll-input">
                    <option value="">Semua Status</option>
                    <option value="menunggu_kurir" @selected(request('status') === 'menunggu_kurir')>Menunggu Kurir</option>
                    <option value="dijemput_kurir" @selected(request('status') === 'dijemput_kurir')>Dijemput Kurir</option>
                    <option value="diproses" @selected(request('status') === 'diproses')>Sedang Dicuci</option>
                    <option value="selesai_cuci" @selected(request('status') === 'selesai_cuci')>Cucian Selesai</option>
                    <option value="diantar_kurir" @selected(request('status') === 'diantar_kurir')>Diantar Kurir</option>
                    <option value="selesai" @selected(request('status') === 'selesai')>Selesai Diterima</option>
                    <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                </select>
            </div>

            @if (Auth::user()?->hasGlobalRole('owner') && $branches->count() > 1)
                <div class="min-w-[180px] flex-1">
                    <label for="filter-branch" class="knoll-label">Filter Cabang</label>
                    <select id="filter-branch" name="branch_id" class="knoll-input">
                        <option value="">Semua Cabang</option>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected((string) request('branch_id') === (string) $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <button type="submit" class="knoll-btn-primary text-xs">Terapkan</button>
            <a href="{{ route('branch.orders.index') }}" class="knoll-btn-secondary bg-white text-xs">Reset</a>
        </form>

        <div class="knoll-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-knoll-charcoal/15 bg-knoll-lavender/50 text-xs font-bold text-knoll-charcoal">
                    <tr>
                        <th class="p-4">Order</th>
                        <th class="p-4">Pelanggan</th>
                        <th class="p-4">Cabang &amp; Kurir</th>
                        <th class="p-4">Layanan &amp; Total</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-knoll-charcoal/10">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="p-4">
                                <p class="font-mono text-xs font-bold text-knoll-charcoal">{{ $order->order_code }}</p>
                                <p class="text-[11px] text-knoll-ink">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-knoll-charcoal">{{ $order->customer_name }}</p>
                                <p class="font-mono text-xs text-knoll-ink">{{ $order->customer_phone }}</p>
                            </td>
                            <td class="p-4 text-xs">
                                <p class="font-bold text-knoll-charcoal">{{ $order->branch?->name ?? '-' }}</p>
                                <p class="text-knoll-ink">Kurir: {{ $order->courier?->name ?? 'Belum dipilih' }}</p>
                            </td>
                            <td class="p-4 text-xs">
                                <p class="font-medium text-knoll-ink">{{ $order->serviceLabel() }}</p>
                                <p class="font-mono font-bold text-knoll-charcoal">Rp {{ number_format($order->finalAmount(), 0, ',', '.') }}</p>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex rounded-lg border px-2.5 py-1 text-xs font-bold {{ $order->statusBadgeClasses() }}">
                                    {{ $order->statusLabel() }}
                                </span>
                            </td>
                            <td class="p-4">
                                <a href="{{ route('branch.orders.show', $order) }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Kelola</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-sm text-knoll-ink">
                                Belum ada pesanan pada filter ini. Klik "Terima Pesanan Baru" untuk membuat pesanan dan mengirim notifikasi ke kurir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $orders->links() }}
        </div>
    </div>
</x-app-layout>
