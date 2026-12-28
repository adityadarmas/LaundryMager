<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-black text-knoll-charcoal">Terima Pesanan Baru &amp; Kirim ke Kurir</h1>
    </x-slot>

    <div class="mx-auto max-w-3xl px-6 py-8">
        <div class="knoll-card p-6">
            @if ($branches->isEmpty())
                <div class="rounded-xl border border-dashed border-knoll-charcoal/25 bg-knoll-blush-soft p-6 text-center">
                    <p class="text-sm font-bold text-knoll-charcoal">Tidak ada cabang aktif yang tersedia untuk akun Anda.</p>
                </div>
            @else
                <form
                    method="POST"
                    action="{{ route('branch.orders.store') }}"
                    class="space-y-4"
                    x-data='{
                        branchId: "{{ old('branch_id', $branches->first()->id) }}",
                        couriersMap: @json($couriersByBranch),
                        get couriers() {
                            return this.couriersMap[this.branchId] || [];
                        }
                    }'
                >
                    @csrf
                    @if ($contactMessage)
                        <input type="hidden" name="contact_message_id" value="{{ $contactMessage->id }}">
                        <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-mint-soft p-3 text-xs text-knoll-charcoal">
                            Data diisi awal dari pesan kontak <strong>{{ $contactMessage->name }}</strong>. Periksa kembali sebelum mengirim notifikasi ke kurir.
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="branch_id" class="knoll-label">Cabang Penanganan *</label>
                            <select id="branch_id" name="branch_id" x-model="branchId" required class="knoll-input">
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                            @error('branch_id')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="assigned_courier_id" class="knoll-label">Pilih Kurir (opsional)</label>
                            <select id="assigned_courier_id" name="assigned_courier_id" class="knoll-input">
                                <option value="">Kirim notifikasi ke semua kurir cabang</option>
                                <template x-for="courier in couriers" :key="courier.id">
                                    <option :value="courier.id" x-text="courier.name"></option>
                                </template>
                            </select>
                            <p class="mt-1 text-xs text-knoll-ink">Bila dikosongkan, kurir cabang tercepat yang menerima akan mengklaim pesanan.</p>
                            @error('assigned_courier_id')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="knoll-label">Nama Pelanggan *</label>
                            <input id="customer_name" name="customer_name" type="text" required value="{{ old('customer_name', $contactMessage?->name) }}" class="knoll-input">
                            @error('customer_name')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="knoll-label">No. WhatsApp / Telepon *</label>
                            <input id="customer_phone" name="customer_phone" type="text" required value="{{ old('customer_phone', $contactMessage?->phone) }}" placeholder="08xxxxxxxxxx" class="knoll-input font-mono">
                            @error('customer_phone')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="pickup_address" class="knoll-label">Alamat Penjemputan *</label>
                        <textarea id="pickup_address" name="pickup_address" rows="2" required class="knoll-input">{{ old('pickup_address', $contactMessage?->pickup_address) }}</textarea>
                        @error('pickup_address')
                            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="service_type" class="knoll-label">Jenis Layanan *</label>
                            @php
                                $defaultService = in_array($contactMessage?->service_type, ['baju', 'karpet', 'keduanya'], true)
                                    ? $contactMessage->service_type
                                    : 'baju';
                            @endphp
                            <select id="service_type" name="service_type" required class="knoll-input">
                                <option value="baju" @selected(old('service_type', $defaultService) === 'baju')>Cuci Baju (Rp {{ number_format($setting->price_per_kg, 0, ',', '.') }}/kg)</option>
                                <option value="karpet" @selected(old('service_type', $defaultService) === 'karpet')>Cuci Karpet (Rp {{ rtrim(rtrim(number_format($setting->price_per_cm2, 4, ',', '.'), '0'), ',') }}/cm2)</option>
                                <option value="keduanya" @selected(old('service_type', $defaultService) === 'keduanya')>Baju &amp; Karpet</option>
                            </select>
                        </div>

                        <div>
                            <label for="distance_km" class="knoll-label">Perkiraan Jarak (km)</label>
                            <input id="distance_km" name="distance_km" type="number" step="0.1" min="0" value="{{ old('distance_km', $contactMessage?->estimated_distance_km ?? 0) }}" class="knoll-input font-mono">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="estimated_weight_kg" class="knoll-label">Est. Berat Baju (kg)</label>
                            <input id="estimated_weight_kg" name="estimated_weight_kg" type="number" step="0.1" min="0" value="{{ old('estimated_weight_kg', 0) }}" class="knoll-input font-mono">
                        </div>

                        <div>
                            <label for="estimated_area_cm2" class="knoll-label">Est. Luas Karpet (cm2)</label>
                            <input id="estimated_area_cm2" name="estimated_area_cm2" type="number" step="100" min="0" value="{{ old('estimated_area_cm2', 0) }}" class="knoll-input font-mono">
                        </div>

                        <div>
                            <label for="discount_amount" class="knoll-label">Diskon Promo (Rp)</label>
                            <input id="discount_amount" name="discount_amount" type="number" step="500" min="0" value="{{ old('discount_amount', 0) }}" class="knoll-input font-mono">
                        </div>
                    </div>

                    <div>
                        <label for="admin_notes" class="knoll-label">Catatan untuk Kurir</label>
                        <textarea id="admin_notes" name="admin_notes" rows="2" class="knoll-input">{{ old('admin_notes', $contactMessage?->message) }}</textarea>
                    </div>

                    <p class="rounded-lg bg-knoll-lavender/50 px-3 py-2 text-xs text-knoll-ink">
                        Batas maksimal waktu penjemputan kurir aktif saat ini: <strong class="font-mono text-knoll-charcoal">{{ $setting->courier_pickup_deadline_minutes ?? 30 }} menit</strong> sejak pesanan diterima kurir (diatur oleh Owner).
                    </p>

                    <div class="flex justify-end gap-3 pt-2">
                        <a href="{{ route('branch.orders.index') }}" class="knoll-btn-secondary bg-white">Batal</a>
                        <button type="submit" class="knoll-btn-primary">Simpan &amp; Notifikasi Kurir</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
