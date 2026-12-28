<x-guest-layout>
    <x-slot name="aside">
        <div class="flex w-full flex-col justify-between rounded-xl border border-knoll-charcoal/15 bg-knoll-paper p-7 shadow-lifted">
            <div>
                <div class="mb-4 flex items-center justify-between border-b border-dashed border-knoll-charcoal/20 pb-3">
                    <span class="text-xs font-bold text-knoll-ink">Panel pengelola</span>
                    <span class="text-xs text-knoll-ink">Akses internal</span>
                </div>

                <h2 class="text-2xl font-black leading-snug tracking-tight text-knoll-charcoal">
                    Satu ruang untuk mengatur tarif, promo, dan pesan pelanggan.
                </h2>
                <p class="mt-2 text-sm leading-relaxed text-knoll-ink">
                    Masuk menggunakan akun yang terdaftar untuk memperbarui harga Rp/kg baju, Rp/cm2 karpet, ongkos jemput, serta daftar kode promo aktif.
                </p>
            </div>

            {{-- Komposisi SVG Knolling 90 derajat bertema alat admin --}}
            <div class="mt-6">
                <svg
                    viewBox="0 0 380 220"
                    width="380"
                    height="220"
                    class="h-auto w-full select-none"
                    role="img"
                    aria-label="Ilustrasi flat lay alat admin Laundry Mager: kartu tarif, daftar promo, dan pin lokasi outlet"
                >
                    <defs>
                        <filter id="loginKnollShadow" x="-12%" y="-12%" width="130%" height="130%">
                            <feDropShadow dx="4" dy="6" stdDeviation="4" flood-color="#2D2D2D" flood-opacity="0.12" />
                        </filter>
                    </defs>

                    <rect x="0" y="0" width="190" height="220" rx="10" fill="#FAE5E8" />
                    <rect x="190" y="0" width="190" height="220" rx="10" fill="#E5F7DC" />
                    <line x1="190" y1="0" x2="190" y2="220" stroke="#2D2D2D" stroke-opacity="0.12" stroke-width="1" stroke-dasharray="4 4" />

                    {{-- Kartu Tarif (kiri) --}}
                    <g filter="url(#loginKnollShadow)">
                        <rect x="20" y="22" width="150" height="106" rx="8" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
                        <rect x="34" y="36" width="60" height="16" rx="4" fill="#CBE4F0" stroke="#2D2D2D" stroke-opacity="0.2" stroke-width="1" />
                        <text x="64" y="48" text-anchor="middle" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="8.5" font-weight="700">TARIF</text>
                        <line x1="34" y1="64" x2="156" y2="64" stroke="#2D2D2D" stroke-opacity="0.14" stroke-width="1" stroke-dasharray="3 3" />
                        <text x="34" y="84" fill="#474747" font-family="Lato, sans-serif" font-size="10" font-weight="700">Baju / kg</text>
                        <text x="156" y="84" text-anchor="end" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="10" font-weight="700">Rp/kg</text>
                        <text x="34" y="108" fill="#474747" font-family="Lato, sans-serif" font-size="10" font-weight="700">Karpet / cm2</text>
                        <text x="156" y="108" text-anchor="end" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="10" font-weight="700">Rp/cm2</text>
                    </g>

                    {{-- Kartu Promo (kanan atas) --}}
                    <g filter="url(#loginKnollShadow)">
                        <rect x="210" y="22" width="150" height="82" rx="8" fill="#E6E6FA" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
                        <rect x="226" y="38" width="118" height="10" rx="3" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.2" stroke-width="1" />
                        <rect x="226" y="56" width="84" height="10" rx="3" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.2" stroke-width="1" />
                        <rect x="226" y="74" width="66" height="16" rx="4" fill="#D0F0C0" stroke="#2D2D2D" stroke-opacity="0.25" stroke-width="1" />
                        <text x="259" y="85" text-anchor="middle" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="8.5" font-weight="700">VOUCHER</text>
                    </g>

                    {{-- Kunci akses (kiri bawah) --}}
                    <g filter="url(#loginKnollShadow)">
                        <rect x="20" y="142" width="150" height="56" rx="8" fill="#CBE4F0" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
                        <circle cx="52" cy="170" r="12" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.55" stroke-width="1.6" />
                        <circle cx="52" cy="170" r="4" fill="#F6D0D6" stroke="#2D2D2D" stroke-opacity="0.45" stroke-width="1.2" />
                        <path d="M64 170 h36 v7 M88 170 v5" fill="none" stroke="#2D2D2D" stroke-opacity="0.6" stroke-width="2" stroke-linecap="round" />
                        <text x="154" y="174" text-anchor="end" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="9" font-weight="700">ROLE</text>
                    </g>

                    {{-- Pin Cabang (kanan bawah) --}}
                    <g filter="url(#loginKnollShadow)">
                        <rect x="210" y="118" width="150" height="80" rx="8" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
                        <path d="M248 134 c-11 0 -18 8 -18 18 c0 13 18 30 18 30 s18 -17 18 -30 c0 -10 -7 -18 -18 -18 z" fill="#F6D0D6" stroke="#2D2D2D" stroke-opacity="0.55" stroke-width="1.6" stroke-linejoin="round" />
                        <circle cx="248" cy="152" r="5" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.5" stroke-width="1.4" />
                        <text x="278" y="152" fill="#2D2D2D" font-family="Lato, sans-serif" font-size="11" font-weight="700">Koordinat</text>
                        <text x="278" y="168" fill="#474747" font-family="JetBrains Mono, monospace" font-size="9">lat / lng</text>
                    </g>
                </svg>
            </div>
        </div>
    </x-slot>

    <div class="mb-6 border-b border-dashed border-knoll-charcoal/20 pb-4">
        <h1 class="text-2xl font-black tracking-tight text-knoll-charcoal">Masuk ke Panel Admin</h1>
        <p class="mt-1 text-sm text-knoll-ink">
            Gunakan email dan kata sandi akun yang sudah terdaftar.
        </p>
    </div>

    <!-- Status sesi (mis. setelah reset kata sandi) -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4" x-data="{ showPassword: false, submitting: false }" @submit="submitting = true">
        @csrf

        <!-- Alamat Email -->
        <div>
            <label for="email" class="knoll-label">Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@laundrymager.com"
                class="knoll-input"
            >
            @error('email')
                <p class="mt-1.5 text-xs font-bold text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <!-- Kata Sandi -->
        <div>
            <label for="password" class="knoll-label">Kata Sandi</label>
            <div class="relative">
                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="knoll-input pr-20"
                >
                <button
                    type="button"
                    @click="showPassword = !showPassword"
                    :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute right-2 top-1/2 -translate-y-1/2 rounded-lg px-2.5 py-1.5 text-xs font-bold text-knoll-charcoal hover:bg-knoll-blue/45"
                >
                    <span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span>
                </button>
            </div>
            @error('password')
                <p class="mt-1.5 text-xs font-bold text-red-700" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <!-- Ingat Saya & Lupa Sandi -->
        <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
            <label for="remember_me" class="inline-flex min-h-[44px] items-center gap-2 text-sm font-medium text-knoll-charcoal">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-knoll-charcoal/40 text-knoll-charcoal focus:ring-2 focus:ring-knoll-blue"
                >
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="inline-flex min-h-[44px] items-center text-xs font-bold text-knoll-charcoal underline decoration-knoll-charcoal/40 underline-offset-4 hover:decoration-knoll-charcoal">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <button type="submit" :disabled="submitting" class="knoll-btn-primary mt-2 w-full">
            <span x-show="!submitting">Masuk</span>
            <span x-show="submitting" x-cloak>Memproses...</span>
        </button>
    </form>
</x-guest-layout>
