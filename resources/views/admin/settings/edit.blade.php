<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold leading-tight text-knoll-charcoal">
                    Pengaturan Tarif &amp; Outlet Laundry Mager
                </h2>
                <p class="mt-0.5 text-sm text-knoll-ink">
                    Atur harga Rp/kg baju, Rp/cm2 karpet, estimasi berat per potong, ongkir, dan info kontak landing page.
                </p>
            </div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="knoll-btn-secondary bg-white text-xs">
                Lihat Landing Page
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">
                    <p class="font-bold">Periksa kembali data yang Anda masukkan:</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6" x-data="{ saving: false }" @submit="saving = true">
                @csrf
                @method('PUT')

                {{-- Bagian 1: Tarif Laundry --}}
                <section class="knoll-card p-6">
                    <h3 class="text-base font-black text-knoll-charcoal">1. Tarif Baju (Rp/kg) &amp; Karpet (Rp/cm2)</h3>
                    <p class="mt-1 text-xs text-knoll-ink">Perubahan langsung berlaku di kalkulator estimasi pada halaman utama.</p>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="price_per_kg" class="knoll-label">Tarif Cuci Baju (Rp / kg) *</label>
                            <input id="price_per_kg" name="price_per_kg" type="number" step="100" min="0" required value="{{ old('price_per_kg', $setting->price_per_kg) }}" class="knoll-input font-mono">
                            @error('price_per_kg')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="price_per_cm2" class="knoll-label">Tarif Cuci Karpet (Rp / cm2) *</label>
                            <input id="price_per_cm2" name="price_per_cm2" type="number" step="0.01" min="0" required value="{{ old('price_per_cm2', $setting->price_per_cm2) }}" class="knoll-input font-mono">
                            <p class="mt-1 text-xs text-knoll-ink">Contoh: Rp 2/cm2 setara Rp 20.000/m2 (10.000 cm2).</p>
                            @error('price_per_cm2')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label for="shirt_weight_kg" class="knoll-label">Berat 1 Baju (kg) *</label>
                            <input id="shirt_weight_kg" name="shirt_weight_kg" type="number" step="0.01" min="0.01" required value="{{ old('shirt_weight_kg', $setting->shirt_weight_kg) }}" class="knoll-input font-mono">
                            @error('shirt_weight_kg')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="pants_weight_kg" class="knoll-label">Berat 1 Celana (kg) *</label>
                            <input id="pants_weight_kg" name="pants_weight_kg" type="number" step="0.01" min="0.01" required value="{{ old('pants_weight_kg', $setting->pants_weight_kg) }}" class="knoll-input font-mono">
                            @error('pants_weight_kg')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="jacket_weight_kg" class="knoll-label">Berat 1 Jaket (kg) *</label>
                            <input id="jacket_weight_kg" name="jacket_weight_kg" type="number" step="0.01" min="0.01" required value="{{ old('jacket_weight_kg', $setting->jacket_weight_kg) }}" class="knoll-input font-mono">
                            @error('jacket_weight_kg')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="min_weight_kg" class="knoll-label">Min. Tagihan (kg) *</label>
                            <input id="min_weight_kg" name="min_weight_kg" type="number" step="0.1" min="0" required value="{{ old('min_weight_kg', $setting->min_weight_kg) }}" class="knoll-input font-mono">
                            @error('min_weight_kg')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Bagian 2: Ongkos Jemput & Jarak --}}
                <section class="knoll-card p-6">
                    <h3 class="text-base font-black text-knoll-charcoal">2. Ongkos Jemput-Antar &amp; Radius Layanan</h3>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <div>
                            <label for="free_delivery_km" class="knoll-label">Gratis Ongkir (km) *</label>
                            <input id="free_delivery_km" name="free_delivery_km" type="number" step="0.1" min="0" required value="{{ old('free_delivery_km', $setting->free_delivery_km) }}" class="knoll-input font-mono">
                            @error('free_delivery_km')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="delivery_fee_per_km" class="knoll-label">Tarif per km (Rp) *</label>
                            <input id="delivery_fee_per_km" name="delivery_fee_per_km" type="number" step="100" min="0" required value="{{ old('delivery_fee_per_km', $setting->delivery_fee_per_km) }}" class="knoll-input font-mono">
                            @error('delivery_fee_per_km')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="max_delivery_km" class="knoll-label">Radius Maks. (km) *</label>
                            <input id="max_delivery_km" name="max_delivery_km" type="number" step="0.5" min="1" required value="{{ old('max_delivery_km', $setting->max_delivery_km) }}" class="knoll-input font-mono">
                            @error('max_delivery_km')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="avg_speed_kmh" class="knoll-label">Kecepatan Kurir (km/j) *</label>
                            <input id="avg_speed_kmh" name="avg_speed_kmh" type="number" step="1" min="5" max="100" required value="{{ old('avg_speed_kmh', $setting->avg_speed_kmh) }}" class="knoll-input font-mono">
                            @error('avg_speed_kmh')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border border-knoll-charcoal/15 bg-knoll-lavender/45 p-4">
                        <div class="grid grid-cols-1 items-center gap-4 sm:grid-cols-12">
                            <div class="sm:col-span-8">
                                <label for="courier_pickup_deadline_minutes" class="knoll-label">Batas Maksimal Waktu Penjemputan Kurir (menit)</label>
                                <p class="text-xs text-knoll-ink">
                                    Dihitung sejak kurir menerima pesanan sampai tiba di lokasi pelanggan. Pengaturan ini khusus peran <strong>Owner</strong>.
                                </p>
                            </div>
                            <div class="sm:col-span-4">
                                @if (Auth::user()?->hasGlobalRole('owner'))
                                    <input id="courier_pickup_deadline_minutes" name="courier_pickup_deadline_minutes" type="number" step="5" min="5" max="240" required value="{{ old('courier_pickup_deadline_minutes', $setting->courier_pickup_deadline_minutes ?? 30) }}" class="knoll-input font-mono">
                                    @error('courier_pickup_deadline_minutes')
                                        <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                                    @enderror
                                @else
                                    <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-paper px-3.5 py-2.5 font-mono text-sm font-bold text-knoll-charcoal">
                                        {{ $setting->courier_pickup_deadline_minutes ?? 30 }} menit
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Bagian 3: Info Outlet & Kontak --}}
                <section class="knoll-card p-6">
                    <h3 class="text-base font-black text-knoll-charcoal">3. Identitas Outlet, Kontak &amp; Koordinat Peta</h3>

                    <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="store_name" class="knoll-label">Nama Brand / Toko *</label>
                            <input id="store_name" name="store_name" type="text" required value="{{ old('store_name', $setting->store_name) }}" class="knoll-input">
                        </div>

                        <div>
                            <label for="store_hours" class="knoll-label">Jam Operasional</label>
                            <input id="store_hours" name="store_hours" type="text" value="{{ old('store_hours', $setting->store_hours) }}" class="knoll-input">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="store_tagline" class="knoll-label">Tagline Hero *</label>
                        <input id="store_tagline" name="store_tagline" type="text" required value="{{ old('store_tagline', $setting->store_tagline) }}" class="knoll-input">
                    </div>

                    <div class="mt-4">
                        <label for="store_address" class="knoll-label">Alamat Outlet</label>
                        <textarea id="store_address" name="store_address" rows="2" class="knoll-input">{{ old('store_address', $setting->store_address) }}</textarea>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label for="store_phone" class="knoll-label">Telepon Tampil</label>
                            <input id="store_phone" name="store_phone" type="text" value="{{ old('store_phone', $setting->store_phone) }}" class="knoll-input font-mono">
                        </div>

                        <div>
                            <label for="store_whatsapp" class="knoll-label">Nomor WhatsApp</label>
                            <input id="store_whatsapp" name="store_whatsapp" type="text" placeholder="6281234567890" value="{{ old('store_whatsapp', $setting->store_whatsapp) }}" class="knoll-input font-mono">
                        </div>

                        <div>
                            <label for="store_email" class="knoll-label">Email Kontak</label>
                            <input id="store_email" name="store_email" type="email" value="{{ old('store_email', $setting->store_email) }}" class="knoll-input">
                        </div>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="store_latitude" class="knoll-label">Latitude Outlet Utama *</label>
                            <input id="store_latitude" name="store_latitude" type="number" step="any" required value="{{ old('store_latitude', $setting->store_latitude) }}" class="knoll-input font-mono">
                            @error('store_latitude')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="store_longitude" class="knoll-label">Longitude Outlet Utama *</label>
                            <input id="store_longitude" name="store_longitude" type="number" step="any" required value="{{ old('store_longitude', $setting->store_longitude) }}" class="knoll-input font-mono">
                            @error('store_longitude')
                                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                <div class="flex justify-end gap-3">
                    <a href="{{ route('dashboard') }}" class="knoll-btn-secondary bg-white">Kembali</a>
                    <button type="submit" :disabled="saving" class="knoll-btn-primary disabled:opacity-60">
                        <span x-show="!saving">Simpan Pengaturan</span>
                        <span x-show="saving" x-cloak>Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
