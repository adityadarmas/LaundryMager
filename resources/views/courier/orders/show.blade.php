<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="font-mono text-xs font-medium text-knoll-ink">TUGAS KURIR / {{ $order->branch?->name }}</p>
                <h1 class="mt-0.5 flex flex-wrap items-center gap-3 text-2xl font-black text-knoll-charcoal">
                    <span class="font-mono">{{ $order->order_code }}</span>
                    <span class="rounded-lg border px-2.5 py-1 text-xs font-bold {{ $order->statusBadgeClasses() }}">{{ $order->statusLabel() }}</span>
                </h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener noreferrer" class="knoll-btn-secondary bg-white text-xs">Cetak Nota / WA</a>
                <a href="{{ route('courier.orders.index') }}" class="knoll-btn-secondary bg-white text-xs">Kembali</a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto grid max-w-[1280px] grid-cols-1 gap-6 px-6 py-8 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-6">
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

            {{-- Batas Waktu Penjemputan (Countdown live) --}}
            @if ($order->status === 'dijemput_kurir' && $order->pickup_deadline_at)
                <section
                    class="knoll-card p-6 {{ $order->isPickupOverdue() ? 'border-red-300 bg-red-50' : 'bg-knoll-blue/50' }}"
                    x-data="{
                        deadline: {{ $order->pickup_deadline_at->timestamp * 1000 }},
                        now: Date.now(),
                        get diffSec() { return Math.floor((this.deadline - this.now) / 1000); },
                        get display() {
                            const abs = Math.abs(this.diffSec);
                            const m = Math.floor(abs / 60);
                            const s = abs % 60;
                            const label = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                            return this.diffSec < 0 ? 'Terlambat ' + label : 'Sisa ' + label;
                        },
                        init() {
                            setInterval(() => { this.now = Date.now(); }, 1000);
                        }
                    }"
                >
                    <p class="font-mono text-xs font-medium text-knoll-ink">BATAS WAKTU PENJEMPUTAN ({{ $order->pickup_deadline_minutes }} MENIT)</p>
                    <p class="mt-1 font-mono text-3xl font-bold text-knoll-charcoal" x-text="display"></p>
                    <p class="mt-1 text-xs text-knoll-ink">
                        Tenggat: {{ $order->pickup_deadline_at->format('d/m/Y H:i') }} WIB
                    </p>
                </section>
            @endif

            <section class="knoll-card p-6">
                <h2 class="text-base font-black text-knoll-charcoal">Detail Pelanggan</h2>
                <dl class="mt-4 space-y-2.5 text-sm">
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">Nama</dt>
                        <dd class="font-bold text-knoll-charcoal">{{ $order->customer_name }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">No. WhatsApp</dt>
                        <dd class="font-mono font-bold text-knoll-charcoal">
                            {{ $order->customer_phone }}
                            @if ($order->customerWhatsappNumber() !== '')
                                <a href="https://wa.me/{{ $order->customerWhatsappNumber() }}" target="_blank" rel="noopener noreferrer" class="ml-2 font-sans text-xs underline">Hubungi WA</a>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">Alamat Penjemputan / Pengantaran</dt>
                        <dd class="text-knoll-charcoal">{{ $order->pickup_address }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-bold text-knoll-ink">Layanan &amp; Tarif Snapshot</dt>
                        <dd class="font-mono text-xs font-bold text-knoll-charcoal">
                            {{ $order->serviceLabel() }} | Rp {{ number_format($order->price_per_kg, 0, ',', '.') }}/kg | Rp {{ rtrim(rtrim(number_format($order->price_per_cm2, 4, ',', '.'), '0'), ',') }}/cm2
                        </dd>
                    </div>
                </dl>

                @if ($order->status === 'menunggu_kurir')
                    <form method="POST" action="{{ route('courier.orders.accept', $order) }}" class="mt-5">
                        @csrf
                        <button type="submit" class="knoll-btn-primary w-full">Terima Pesanan Ini</button>
                    </form>
                @endif
            </section>
        </div>

        <div class="space-y-6 lg:col-span-6">
            {{-- Form Ukur Ulang saat tiba --}}
            @if (in_array($order->status, ['dijemput_kurir', 'diproses'], true))
                <section class="knoll-card p-6">
                    <h2 class="text-base font-black text-knoll-charcoal">Ukur Ulang Cucian di Lokasi</h2>
                    <p class="mt-1 text-xs text-knoll-ink">
                        Total otomatis dihitung memakai tarif yang tersimpan pada pesanan, lalu nota thermal &amp; WhatsApp siap dicetak.
                    </p>

                    <form method="POST" action="{{ route('courier.orders.remeasure', $order) }}" class="mt-4 space-y-4">
                        @csrf

                        <div>
                            <label for="actual_weight_kg" class="knoll-label">Berat Aktual Baju (kg)</label>
                            <input id="actual_weight_kg" name="actual_weight_kg" type="number" step="0.01" min="0" value="{{ old('actual_weight_kg', $order->actual_weight_kg > 0 ? $order->actual_weight_kg : $order->estimated_weight_kg) }}" class="knoll-input font-mono">
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="actual_carpet_length_cm" class="knoll-label">Panjang Karpet (cm)</label>
                                <input id="actual_carpet_length_cm" name="actual_carpet_length_cm" type="number" step="0.5" min="0" value="{{ old('actual_carpet_length_cm', $order->actual_carpet_length_cm) }}" class="knoll-input font-mono">
                            </div>

                            <div>
                                <label for="actual_carpet_width_cm" class="knoll-label">Lebar Karpet (cm)</label>
                                <input id="actual_carpet_width_cm" name="actual_carpet_width_cm" type="number" step="0.5" min="0" value="{{ old('actual_carpet_width_cm', $order->actual_carpet_width_cm) }}" class="knoll-input font-mono">
                            </div>
                        </div>

                        <div>
                            <label for="measurement_notes" class="knoll-label">Catatan Kondisi Cucian</label>
                            <textarea id="measurement_notes" name="measurement_notes" rows="2" placeholder="Contoh: 2 karpet sedang, noda kopi di sudut." class="knoll-input">{{ old('measurement_notes', $order->measurement_notes) }}</textarea>
                        </div>

                        <button type="submit" class="knoll-btn-primary w-full">Simpan Hasil Ukur Ulang</button>
                    </form>

                    @if ($order->measured_at)
                        <div class="mt-4 flex flex-wrap gap-2 border-t border-dashed border-knoll-charcoal/20 pt-4">
                            <a href="{{ route('orders.receipt', $order) }}" target="_blank" rel="noopener noreferrer" class="knoll-btn-secondary flex-1 bg-white text-xs">
                                Cetak Nota Thermal
                            </a>
                            @if ($order->customerWhatsappNumber() !== '')
                                <a href="https://wa.me/{{ $order->customerWhatsappNumber() }}?text={{ rawurlencode($order->receiptMessageText()) }}" target="_blank" rel="noopener noreferrer" class="knoll-btn-secondary flex-1 bg-knoll-mint text-xs">
                                    Kirim Nota via WA
                                </a>
                            @endif
                        </div>
                    @endif
                </section>
            @endif

            {{-- Form Selesaikan Pesanan (hanya setelah admin cabang ubah ke Diantar Kurir) --}}
            @if ($order->status === 'diantar_kurir')
                <section class="knoll-card border-knoll-charcoal/25 bg-knoll-mint-soft p-6">
                    <h2 class="text-base font-black text-knoll-charcoal">Konfirmasi Cucian Diterima Pelanggan</h2>
                    <p class="mt-1 text-xs text-knoll-ink">
                        Isi nama penerima untuk menyelesaikan pesanan dan memasukkannya ke rekap perolehan cabang.
                    </p>

                    <form method="POST" action="{{ route('courier.orders.complete', $order) }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label for="received_by_name" class="knoll-label">Nama Penerima *</label>
                            <input id="received_by_name" name="received_by_name" type="text" required value="{{ old('received_by_name', $order->customer_name) }}" class="knoll-input">
                        </div>

                        <div>
                            <label for="delivery_note" class="knoll-label">Catatan Pengantaran</label>
                            <textarea id="delivery_note" name="delivery_note" rows="2" class="knoll-input">{{ old('delivery_note') }}</textarea>
                        </div>

                        <button type="submit" class="knoll-btn-primary w-full">Selesaikan Pesanan</button>
                    </form>
                </section>
            @endif

            @if ($order->status === 'selesai')
                <section class="knoll-card bg-knoll-mint p-6">
                    <h2 class="text-base font-black text-knoll-charcoal">Pesanan Selesai</h2>
                    <p class="mt-1 text-sm text-knoll-charcoal">
                        Diterima oleh <strong>{{ $order->received_by_name }}</strong> pada {{ $order->delivered_at?->format('d/m/Y H:i') }}.
                    </p>
                    <p class="mt-2 font-mono text-lg font-bold text-knoll-charcoal">
                        Total: Rp {{ number_format($order->finalAmount(), 0, ',', '.') }}
                    </p>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
