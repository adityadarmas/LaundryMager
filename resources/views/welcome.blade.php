<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $settings->store_name }} | Laundry Jemput Antar & Kalkulator Estimasi</title>
    <meta name="description" content="Pesan jemput laundry baju dan karpet dari rumah. Pilih titik di peta untuk memperkirakan jarak tempuh, dan hitung estimasi berat atau luas cm2 secara langsung.">

    {{-- Google Fonts: Lato & JetBrains Mono --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">

    {{-- Leaflet.js untuk peta interaktif --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin="" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-knoll-blush font-sans text-knoll-charcoal antialiased overflow-x-hidden">
    {{-- Skip link untuk aksesibilitas keyboard --}}
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[500] focus:rounded-xl focus:border focus:border-knoll-charcoal focus:bg-knoll-paper focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-knoll-charcoal">
        Loncat ke konten utama
    </a>

    {{-- Navigasi Utama (sticky-nav: z-100) --}}
    <header x-data="{ mobileOpen: false }" @keydown.escape.window="mobileOpen = false" class="sticky top-0 z-[100] border-b border-knoll-charcoal/15 bg-knoll-paper/95">
        <div class="mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-6 py-3.5">
            <a href="#beranda" class="flex min-h-[44px] items-center gap-2.5 text-lg font-black tracking-tight text-knoll-charcoal">
                <svg width="28" height="28" viewBox="0 0 28 28" aria-hidden="true" class="shrink-0">
                    <rect x="2" y="2" width="11" height="11" rx="3" fill="#F6D0D6" stroke="#2D2D2D" stroke-width="1.5" />
                    <rect x="15" y="2" width="11" height="11" rx="3" fill="#CBE4F0" stroke="#2D2D2D" stroke-width="1.5" />
                    <rect x="2" y="15" width="11" height="11" rx="3" fill="#D0F0C0" stroke="#2D2D2D" stroke-width="1.5" />
                    <rect x="15" y="15" width="11" height="11" rx="3" fill="#E6E6FA" stroke="#2D2D2D" stroke-width="1.5" />
                </svg>
                <span>{{ $settings->store_name }}</span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-1 md:flex">
                <a href="#promo" class="min-h-[44px] inline-flex items-center rounded-xl px-3.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-blush-soft">Promosi</a>
                <a href="#peta" class="min-h-[44px] inline-flex items-center rounded-xl px-3.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-blue/50">Peta Jarak</a>
                <a href="#estimasi" class="min-h-[44px] inline-flex items-center rounded-xl px-3.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-mint-soft">Estimasi Berat</a>
                <a href="#kontak" class="min-h-[44px] inline-flex items-center rounded-xl px-3.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-lavender">Kontak Kami</a>
                <a href="{{ route('orders.track') }}" class="min-h-[44px] inline-flex items-center rounded-xl px-3.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-blue/40">Lacak Cucian</a>
            </nav>

            <div class="hidden items-center gap-2.5 md:flex">
                @auth
                    <a href="{{ route('dashboard') }}" class="knoll-btn-secondary px-4 py-2 text-xs">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="knoll-btn-secondary px-4 py-2 text-xs">Masuk Admin</a>
                @endauth
                <a href="#estimasi" class="knoll-btn-primary px-4 py-2 text-xs">Hitung Cucian</a>
            </div>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="menu-mobile"
                aria-label="Buka atau tutup menu navigasi"
                class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/20 bg-knoll-paper text-knoll-charcoal md:hidden"
            >
                <svg x-show="!mobileOpen" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
                <svg x-show="mobileOpen" x-cloak width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>

        <nav id="menu-mobile" aria-label="Navigasi seluler" x-show="mobileOpen" x-cloak class="border-t border-knoll-charcoal/15 bg-knoll-paper px-6 py-4 md:hidden">
            <div class="flex flex-col gap-1.5">
                <a href="#promo" @click="mobileOpen = false" class="min-h-[44px] flex items-center rounded-xl px-3 text-sm font-bold hover:bg-knoll-blush-soft">Promosi</a>
                <a href="#peta" @click="mobileOpen = false" class="min-h-[44px] flex items-center rounded-xl px-3 text-sm font-bold hover:bg-knoll-blue/50">Peta Jarak</a>
                <a href="#estimasi" @click="mobileOpen = false" class="min-h-[44px] flex items-center rounded-xl px-3 text-sm font-bold hover:bg-knoll-mint-soft">Estimasi Berat</a>
                <a href="#kontak" @click="mobileOpen = false" class="min-h-[44px] flex items-center rounded-xl px-3 text-sm font-bold hover:bg-knoll-lavender">Kontak Kami</a>
                <a href="{{ route('orders.track') }}" @click="mobileOpen = false" class="min-h-[44px] flex items-center rounded-xl px-3 text-sm font-bold hover:bg-knoll-blue/40">Lacak Cucian</a>
                <div class="mt-2 flex flex-col gap-2 border-t border-knoll-charcoal/10 pt-3">
                    <a href="#estimasi" @click="mobileOpen = false" class="knoll-btn-primary w-full">Hitung Cucian</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="knoll-btn-secondary w-full">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="knoll-btn-secondary w-full">Masuk Admin</a>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="konten-utama">
        {{-- 1. HERO SECTION (Split-screen 50/50 pastel flat lay) --}}
        <section id="beranda" class="relative min-h-[calc(100dvh-73px)] border-b border-knoll-charcoal/15 bg-knoll-blush">
            <div class="pointer-events-none absolute inset-y-0 right-0 hidden w-1/2 bg-knoll-lavender/80 lg:block" aria-hidden="true"></div>

            <div class="relative mx-auto grid max-w-[1280px] grid-cols-1 items-center gap-10 px-6 py-14 lg:min-h-[calc(100dvh-73px)] lg:grid-cols-2 lg:gap-14 lg:py-20">
                <div class="max-w-[60ch]">
                    <h1 class="text-[clamp(2.4rem,5vw,4rem)] font-black leading-[1.08] tracking-tight text-knoll-charcoal">
                        Cucian numpuk, tapi lagi mager? Kami jemput ke pintu.
                    </h1>

                    <p class="mt-5 text-base leading-[1.65] text-knoll-ink sm:text-lg">
                        {{ $settings->store_tagline }} Pilih lokasi rumah Anda di peta untuk melihat perkiraan jarak tempuh, lalu hitung estimasi baju per jumlah potong atau karpet per cm2 sebelum kurir datang.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#estimasi" class="knoll-btn-primary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="4" y="3" width="16" height="18" rx="2" />
                                <path d="M8 7h8M8 11h2M14 11h2M8 15h2M14 15h2" />
                            </svg>
                            Hitung Estimasi Cucian
                        </a>
                        <a href="#peta" class="knoll-btn-secondary bg-knoll-paper/70">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                            Pilih Titik Rumah di Peta
                        </a>
                    </div>

                    <dl class="mt-10 grid grid-cols-1 gap-3 border-t border-knoll-charcoal/15 pt-6 sm:grid-cols-2">
                        <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-paper/85 p-3.5">
                            <dt class="text-xs font-bold text-knoll-ink">Tarif Baju (per kg)</dt>
                            <dd class="mt-1 font-mono text-lg font-bold text-knoll-charcoal">
                                Rp {{ number_format($settings->price_per_kg, 0, ',', '.') }}<span class="text-xs font-normal text-knoll-ink"> / kg</span>
                            </dd>
                        </div>
                        <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-paper/85 p-3.5">
                            <dt class="text-xs font-bold text-knoll-ink">Tarif Karpet (per cm2)</dt>
                            <dd class="mt-1 font-mono text-lg font-bold text-knoll-charcoal">
                                Rp {{ rtrim(rtrim(number_format($settings->price_per_cm2, 4, ',', '.'), '0'), ',') }}<span class="text-xs font-normal text-knoll-ink"> / cm2</span>
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="flex justify-center lg:justify-end">
                    <x-knolling-hero-art
                        :price-per-kg="$settings->price_per_kg"
                        :price-per-cm2="$settings->price_per_cm2"
                    />
                </div>
            </div>
        </section>

        {{-- 2. PROMOSI (Zig-zag asymmetric layout, bukan 3 kolom sama rata) --}}
        <section id="promo" class="border-b border-knoll-charcoal/15 bg-knoll-paper" style="padding-block: clamp(4rem, 8vw, 7rem);">
            <div class="mx-auto max-w-[1280px] px-6">
                <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-[60ch]">
                        <p class="text-xs font-bold text-knoll-ink">Promosi aktif</p>
                        <h2 class="mt-1.5 text-2xl font-black tracking-tight text-knoll-charcoal sm:text-3xl">
                            Kode promo yang bisa langsung dipakai di kalkulator
                        </h2>
                    </div>
                    <p class="max-w-[44ch] text-sm leading-relaxed text-knoll-ink">
                        Tekan tombol pakai untuk mengisi kode promo ke estimasi biaya secara otomatis. Semua promo diatur langsung dari halaman Admin.
                    </p>
                </div>

                @if ($promotions->isEmpty())
                    <div class="rounded-xl border border-dashed border-knoll-charcoal/30 bg-knoll-blush-soft p-8 text-center">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="mx-auto text-knoll-ink" aria-hidden="true">
                            <path d="M20 12v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8" />
                            <path d="M2 7h20v5H2z" />
                            <path d="M12 22V7" />
                        </svg>
                        <h3 class="mt-3 text-base font-bold text-knoll-charcoal">Belum ada promo aktif saat ini</h3>
                        <p class="mx-auto mt-1 max-w-[48ch] text-sm text-knoll-ink">
                            Admin dapat menambahkan kode promo baru melalui menu Kelola Promo. Anda tetap dapat menghitung estimasi harga reguler di bawah.
                        </p>
                        <a href="#estimasi" class="knoll-btn-primary mt-5">Lanjut ke Estimasi Biaya</a>
                    </div>
                @else
                    <div class="flex flex-col gap-6">
                        @foreach ($promotions as $index => $promo)
                            @php
                                $bgTone = match ($index % 3) {
                                    0 => 'bg-knoll-mint-soft',
                                    1 => 'bg-knoll-lavender',
                                    default => 'bg-knoll-blush-soft',
                                };
                                $isReversed = $index % 2 === 1;
                            @endphp
                            <article class="knoll-reveal grid grid-cols-1 items-center gap-6 rounded-xl border border-knoll-charcoal/15 {{ $bgTone }} p-6 shadow-flat md:grid-cols-12 md:p-8">
                                <div class="md:col-span-5 {{ $isReversed ? 'md:order-2' : 'md:order-1' }}">
                                    <div class="rounded-xl border border-knoll-charcoal/20 bg-knoll-paper p-5">
                                        <p class="font-mono text-xs font-medium text-knoll-ink">{{ $promo->appliesToLabel() }}</p>
                                        <p class="mt-1 font-mono text-3xl font-bold text-knoll-charcoal">{{ $promo->formattedValue() }}</p>
                                        <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-dashed border-knoll-charcoal/20 pt-3">
                                            <span class="rounded-lg border border-knoll-charcoal/25 bg-knoll-blue/40 px-2.5 py-1 font-mono text-xs font-bold text-knoll-charcoal">
                                                {{ strtoupper($promo->code) }}
                                            </span>
                                            <button
                                                type="button"
                                                data-copy-code="{{ strtoupper($promo->code) }}"
                                                class="min-h-[44px] rounded-lg px-2.5 text-xs font-bold text-knoll-charcoal underline decoration-knoll-charcoal/40 underline-offset-4 hover:decoration-knoll-charcoal"
                                            >
                                                Salin kode
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="md:col-span-7 {{ $isReversed ? 'md:order-1' : 'md:order-2' }}">
                                    <h3 class="text-xl font-black text-knoll-charcoal">{{ $promo->title }}</h3>
                                    <p class="mt-2 max-w-[60ch] text-sm leading-relaxed text-knoll-ink sm:text-base">{{ $promo->description }}</p>

                                    <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-xs font-medium text-knoll-ink">
                                        <span>
                                            Minimal order:
                                            <strong class="font-mono text-knoll-charcoal">
                                                {{ $promo->min_order_amount > 0 ? 'Rp '.number_format($promo->min_order_amount, 0, ',', '.') : 'Tanpa minimum' }}
                                            </strong>
                                        </span>
                                        <span>
                                            Berlaku sampai:
                                            <strong class="font-mono text-knoll-charcoal">
                                                {{ $promo->valid_until ? $promo->valid_until->format('d/m/Y') : 'Selama periode berjalan' }}
                                            </strong>
                                        </span>
                                    </div>

                                    <div class="mt-5">
                                        <button
                                            type="button"
                                            data-apply-promo="{{ strtoupper($promo->code) }}"
                                            class="knoll-btn-primary"
                                        >
                                            Pakai di Kalkulator
                                        </button>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- 3. PETA LOKASI ALA GOOGLE MAPS --}}
        <section id="peta" class="border-b border-knoll-charcoal/15 bg-knoll-blue/45" style="padding-block: clamp(4rem, 8vw, 7rem);">
            <div class="mx-auto max-w-[1280px] px-6">
                <div class="mb-10 max-w-[64ch]">
                    <p class="text-xs font-bold text-knoll-ink">Lokasi penjemputan</p>
                    <h2 class="mt-1.5 text-2xl font-black tracking-tight text-knoll-charcoal sm:text-3xl">
                        Tentukan titik rumah Anda untuk memperkirakan jarak tempuh
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-knoll-ink sm:text-base">
                        Klik area peta, geser pin rumah, cari nama jalan, atau tekan tombol lokasi GPS. Jarak dan biaya jemput-antar otomatis tersambung ke kalkulator estimasi.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    {{-- Panel Kontrol Peta (kiri) --}}
                    <div class="knoll-card flex flex-col gap-5 p-5 sm:p-6 lg:col-span-4">
                        @if ($branches->count() > 0)
                            <div>
                                <label for="branch-select" class="knoll-label">Pilih Cabang Terdekat</label>
                                <select id="branch-select" class="knoll-input">
                                    <option value="default">{{ $settings->store_name }} (Outlet Utama)</option>
                                    @foreach ($branches as $branch)
                                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div>
                            <label for="address-search" class="knoll-label">Cari Alamat atau Kawasan</label>
                            <form id="address-search-form" class="flex gap-2">
                                <input
                                    id="address-search"
                                    type="text"
                                    placeholder="Contoh: Jl. Ijen, Malang"
                                    class="knoll-input"
                                    autocomplete="street-address"
                                >
                                <button type="submit" id="address-search-btn" class="knoll-btn-primary shrink-0 px-4">
                                    Cari
                                </button>
                            </form>
                            <p id="address-search-status" class="mt-2 hidden text-xs font-medium text-knoll-ink" role="status" aria-live="polite"></p>
                            <ul id="address-search-results" class="mt-2 hidden max-h-44 overflow-y-auto rounded-xl border border-knoll-charcoal/15 bg-white divide-y divide-knoll-charcoal/10"></ul>
                        </div>

                        <button type="button" id="btn-locate-gps" class="knoll-btn-secondary w-full bg-white">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="4" />
                                <path d="M12 2v3M12 19v3M2 12h3M19 12h3" />
                            </svg>
                            Gunakan Lokasi Saya (GPS)
                        </button>

                        {{-- Hasil Perkiraan Jarak & Waktu --}}
                        <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-lavender/55 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-xs font-bold text-knoll-ink">Perkiraan Jarak Tempuh</p>
                                    <p id="map-distance-display" class="mt-0.5 font-mono text-2xl font-bold text-knoll-charcoal">0,0 km</p>
                                </div>
                                <span id="map-zone-badge" class="rounded-lg border border-knoll-charcoal/20 bg-knoll-mint px-2.5 py-1 text-xs font-bold text-knoll-charcoal">
                                    Dalam Jangkauan
                                </span>
                            </div>

                            <dl class="mt-4 grid grid-cols-2 gap-3 border-t border-knoll-charcoal/15 pt-3 text-xs">
                                <div>
                                    <dt class="font-bold text-knoll-ink">Estimasi Waktu</dt>
                                    <dd id="map-duration-display" class="mt-0.5 font-mono text-sm font-bold text-knoll-charcoal">0 menit</dd>
                                </div>
                                <div>
                                    <dt class="font-bold text-knoll-ink">Biaya Jemput-Antar</dt>
                                    <dd id="map-fee-display" class="mt-0.5 font-mono text-sm font-bold text-knoll-charcoal">Rp 0</dd>
                                </div>
                            </dl>

                            <p class="mt-3 text-xs leading-relaxed text-knoll-ink">
                                Gratis <strong class="font-mono text-knoll-charcoal">{{ rtrim(rtrim(number_format($settings->free_delivery_km, 2, ',', '.'), '0'), ',') }} km</strong> pertama, setelah itu <strong class="font-mono text-knoll-charcoal">Rp {{ number_format($settings->delivery_fee_per_km, 0, ',', '.') }}/km</strong>. Jarak dihitung dengan faktor koreksi jalan (~1,25x garis lurus).
                            </p>
                        </div>

                        {{-- Input manual cadangan jika peta sulit diakses --}}
                        <div class="border-t border-dashed border-knoll-charcoal/20 pt-4">
                            <label for="manual-distance" class="knoll-label">Atau Atur Jarak Manual (km)</label>
                            <div class="flex items-center gap-3">
                                <input
                                    id="manual-distance-slider"
                                    type="range"
                                    min="0"
                                    max="{{ max(15, (int) ceil($settings->max_delivery_km)) }}"
                                    step="0.5"
                                    value="1.5"
                                    aria-label="Geser untuk mengatur jarak tempuh dalam kilometer"
                                    class="h-2 flex-1 cursor-pointer accent-knoll-charcoal"
                                >
                                <input
                                    id="manual-distance"
                                    type="number"
                                    min="0"
                                    max="100"
                                    step="0.1"
                                    value="1.5"
                                    class="knoll-input w-24 text-center font-mono"
                                >
                            </div>
                        </div>

                        <a
                            id="google-maps-dir-link"
                            href="https://www.google.com/maps"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl border border-knoll-charcoal/20 bg-white px-4 py-2 text-xs font-bold text-knoll-charcoal hover:bg-knoll-blue/40"
                        >
                            Buka Rute di Google Maps
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M14 5h5v5M19 5l-9 9M5 9v10h10" />
                            </svg>
                        </a>
                    </div>

                    {{-- Peta Interaktif (kanan) --}}
                    <div class="knoll-card flex flex-col overflow-hidden lg:col-span-8">
                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-knoll-charcoal/15 bg-knoll-paper px-4 py-3 text-xs">
                            <div class="flex flex-wrap items-center gap-4">
                                <span class="inline-flex items-center gap-2 font-bold text-knoll-charcoal">
                                    <span class="inline-block h-3 w-3 rounded-full border border-knoll-charcoal bg-knoll-mint" aria-hidden="true"></span>
                                    Outlet Laundry Mager
                                </span>
                                <span class="inline-flex items-center gap-2 font-bold text-knoll-charcoal">
                                    <span class="inline-block h-3 w-3 rounded-full border border-knoll-charcoal bg-knoll-blush" aria-hidden="true"></span>
                                    Titik Rumah Anda (geser pin)
                                </span>
                            </div>
                            <span id="map-coords-display" class="font-mono text-xs text-knoll-ink">-7.95650, 112.62500</span>
                        </div>

                        <div class="relative h-[420px] w-full sm:h-[500px]">
                            <div id="pickup-map" class="laundry-map h-full w-full" aria-label="Peta interaktif untuk memilih lokasi penjemputan"></div>
                            <div id="map-fallback-notice" class="absolute inset-x-4 bottom-4 z-[200] hidden rounded-xl border border-knoll-charcoal/25 bg-knoll-paper/95 p-3 text-xs font-medium text-knoll-charcoal shadow-flat">
                                Peta sedang memuat atau koneksi peta terputus. Anda tetap bisa mengatur jarak tempuh melalui kolom jarak manual di sebelah kiri.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 4. ESTIMASI BERAT (Baju per jumlah potong vs Karpet per cm2) --}}
        <section id="estimasi" class="border-b border-knoll-charcoal/15 bg-knoll-mint-soft" style="padding-block: clamp(4rem, 8vw, 7rem);">
            <div class="mx-auto max-w-[1280px] px-6">
                <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-[64ch]">
                        <p class="text-xs font-bold text-knoll-ink">Kalkulator estimasi</p>
                        <h2 class="mt-1.5 text-2xl font-black tracking-tight text-knoll-charcoal sm:text-3xl">
                            Hitung estimasi berat baju atau luas karpet Anda
                        </h2>
                    </div>
                    <p class="rounded-xl border border-knoll-charcoal/15 bg-knoll-paper px-4 py-2.5 text-xs font-medium text-knoll-ink">
                        Tarif Rp/kg dan Rp/cm2 dikelola langsung oleh <strong class="text-knoll-charcoal">Admin</strong>.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                    {{-- Input Estimasi (kiri) --}}
                    <div class="flex flex-col gap-5 lg:col-span-7">
                        {{-- Pilihan Jenis Cucian --}}
                        <div class="knoll-card p-5 sm:p-6">
                            <p class="mb-3 text-sm font-bold text-knoll-charcoal">Pilih Jenis Cucian</p>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3" role="tablist" aria-label="Pilih jenis estimasi cucian">
                                <button
                                    type="button"
                                    role="tab"
                                    data-service-tab="baju"
                                    aria-selected="true"
                                    class="service-tab min-h-[48px] rounded-xl border-[1.5px] border-knoll-charcoal bg-knoll-blue px-4 py-2.5 text-sm font-bold text-knoll-charcoal transition"
                                >
                                    Cuci Baju (jumlah)
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    data-service-tab="karpet"
                                    aria-selected="false"
                                    class="service-tab min-h-[48px] rounded-xl border-[1.5px] border-knoll-charcoal/25 bg-white px-4 py-2.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-mint-soft"
                                >
                                    Cuci Karpet (cm2)
                                </button>
                                <button
                                    type="button"
                                    role="tab"
                                    data-service-tab="keduanya"
                                    aria-selected="false"
                                    class="service-tab min-h-[48px] rounded-xl border-[1.5px] border-knoll-charcoal/25 bg-white px-4 py-2.5 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-lavender"
                                >
                                    Keduanya
                                </button>
                            </div>
                        </div>

                        {{-- Panel Estimasi Baju (dihitung dari jumlah baju) --}}
                        <div id="panel-baju" class="knoll-card p-5 sm:p-6">
                            <div class="mb-5 flex flex-wrap items-start justify-between gap-3 border-b border-dashed border-knoll-charcoal/20 pb-4">
                                <div>
                                    <h3 class="text-lg font-black text-knoll-charcoal">Estimasi Baju berdasarkan Jumlah Potong</h3>
                                    <p class="mt-1 text-xs text-knoll-ink">
                                        Tarif aktif: <strong class="font-mono text-knoll-charcoal">Rp {{ number_format($settings->price_per_kg, 0, ',', '.') }}/kg</strong>
                                        (min. tagihan <strong class="font-mono text-knoll-charcoal">{{ rtrim(rtrim(number_format($settings->min_weight_kg, 2, ',', '.'), '0'), ',') }} kg</strong>)
                                    </p>
                                </div>
                                <span id="baju-kg-badge" class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blue px-3 py-1.5 font-mono text-xs font-bold text-knoll-charcoal">
                                    0,00 kg
                                </span>
                            </div>

                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                                <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-blue/25 p-4">
                                    <label for="qty-baju" class="knoll-label">Baju / Atasan</label>
                                    <div class="flex items-center gap-2">
                                        <button type="button" data-step-target="qty-baju" data-step="-1" aria-label="Kurangi jumlah baju" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/25 bg-white font-bold text-knoll-charcoal hover:bg-knoll-blue">-</button>
                                        <input id="qty-baju" type="number" min="0" max="500" value="8" class="knoll-input text-center font-mono">
                                        <button type="button" data-step-target="qty-baju" data-step="1" aria-label="Tambah jumlah baju" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/25 bg-white font-bold text-knoll-charcoal hover:bg-knoll-blue">+</button>
                                    </div>
                                    <p class="mt-2 font-mono text-xs text-knoll-ink">~{{ rtrim(rtrim(number_format($settings->shirt_weight_kg, 3, ',', '.'), '0'), ',') }} kg / potong</p>
                                </div>

                                <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-blue/25 p-4">
                                    <label for="qty-celana" class="knoll-label">Celana / Rok</label>
                                    <div class="flex items-center gap-2">
                                        <button type="button" data-step-target="qty-celana" data-step="-1" aria-label="Kurangi jumlah celana" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/25 bg-white font-bold text-knoll-charcoal hover:bg-knoll-blue">-</button>
                                        <input id="qty-celana" type="number" min="0" max="500" value="4" class="knoll-input text-center font-mono">
                                        <button type="button" data-step-target="qty-celana" data-step="1" aria-label="Tambah jumlah celana" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/25 bg-white font-bold text-knoll-charcoal hover:bg-knoll-blue">+</button>
                                    </div>
                                    <p class="mt-2 font-mono text-xs text-knoll-ink">~{{ rtrim(rtrim(number_format($settings->pants_weight_kg, 3, ',', '.'), '0'), ',') }} kg / potong</p>
                                </div>

                                <div class="rounded-xl border border-knoll-charcoal/15 bg-knoll-blue/25 p-4">
                                    <label for="qty-jaket" class="knoll-label">Jaket / Tebal</label>
                                    <div class="flex items-center gap-2">
                                        <button type="button" data-step-target="qty-jaket" data-step="-1" aria-label="Kurangi jumlah jaket" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/25 bg-white font-bold text-knoll-charcoal hover:bg-knoll-blue">-</button>
                                        <input id="qty-jaket" type="number" min="0" max="500" value="1" class="knoll-input text-center font-mono">
                                        <button type="button" data-step-target="qty-jaket" data-step="1" aria-label="Tambah jumlah jaket" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/25 bg-white font-bold text-knoll-charcoal hover:bg-knoll-blue">+</button>
                                    </div>
                                    <p class="mt-2 font-mono text-xs text-knoll-ink">~{{ rtrim(rtrim(number_format($settings->jacket_weight_kg, 3, ',', '.'), '0'), ',') }} kg / potong</p>
                                </div>
                            </div>

                            <p id="baju-min-note" class="mt-4 hidden rounded-lg border border-knoll-charcoal/15 bg-knoll-blush-soft px-3 py-2 text-xs text-knoll-charcoal"></p>
                        </div>

                        {{-- Panel Estimasi Karpet (dihitung dari cm2) --}}
                        <div id="panel-karpet" class="knoll-card hidden p-5 sm:p-6">
                            <div class="mb-5 flex flex-wrap items-start justify-between gap-3 border-b border-dashed border-knoll-charcoal/20 pb-4">
                                <div>
                                    <h3 class="text-lg font-black text-knoll-charcoal">Estimasi Karpet berdasarkan Luas cm2</h3>
                                    <p class="mt-1 text-xs text-knoll-ink">
                                        Tarif aktif: <strong class="font-mono text-knoll-charcoal">Rp {{ rtrim(rtrim(number_format($settings->price_per_cm2, 4, ',', '.'), '0'), ',') }}/cm2</strong>
                                        (setara <strong class="font-mono text-knoll-charcoal">Rp {{ number_format($settings->price_per_cm2 * 10000, 0, ',', '.') }}/m2</strong>)
                                    </p>
                                </div>
                                <span id="karpet-area-badge" class="rounded-lg border border-knoll-charcoal/20 bg-knoll-mint px-3 py-1.5 font-mono text-xs font-bold text-knoll-charcoal">
                                    0 cm2
                                </span>
                            </div>

                            <div class="mb-4 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-knoll-ink">Ukuran umum:</span>
                                <button type="button" data-carpet-preset="100x150" class="min-h-[40px] rounded-lg border border-knoll-charcoal/20 bg-white px-3 text-xs font-bold text-knoll-charcoal hover:bg-knoll-mint-soft">100 x 150 cm</button>
                                <button type="button" data-carpet-preset="150x200" class="min-h-[40px] rounded-lg border border-knoll-charcoal/20 bg-white px-3 text-xs font-bold text-knoll-charcoal hover:bg-knoll-mint-soft">150 x 200 cm</button>
                                <button type="button" data-carpet-preset="200x300" class="min-h-[40px] rounded-lg border border-knoll-charcoal/20 bg-white px-3 text-xs font-bold text-knoll-charcoal hover:bg-knoll-mint-soft">200 x 300 cm</button>
                            </div>

                            <div id="carpet-items-list" class="flex flex-col gap-3">
                                {{-- Diisi oleh JavaScript --}}
                            </div>

                            <button type="button" id="btn-add-carpet" class="knoll-btn-secondary mt-4 bg-white">
                                + Tambah Karpet Lain
                            </button>
                        </div>
                    </div>

                    {{-- Ringkasan Struk Estimasi (kanan) --}}
                    <div class="lg:col-span-5">
                        <div class="knoll-card sticky top-24 p-5 sm:p-6">
                            <div class="flex items-center justify-between border-b border-dashed border-knoll-charcoal/25 pb-4">
                                <div>
                                    <p class="font-mono text-xs font-medium text-knoll-ink">RINGKASAN ESTIMASI</p>
                                    <h3 class="mt-0.5 text-lg font-black text-knoll-charcoal">{{ $settings->store_name }}</h3>
                                </div>
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="text-knoll-charcoal" aria-hidden="true">
                                    <path d="M4 3h16v18l-3-2-3 2-2-2-2 2-3-2-3 2V3z" />
                                    <path d="M8 8h8M8 12h6" />
                                </svg>
                            </div>

                            <div class="mt-4 flex flex-col gap-3 text-sm">
                                <div id="summary-row-baju" class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-knoll-charcoal">Cuci Baju</p>
                                        <p id="summary-detail-baju" class="text-xs text-knoll-ink">0 potong</p>
                                    </div>
                                    <p id="summary-price-baju" class="font-mono font-bold text-knoll-charcoal whitespace-nowrap">Rp 0</p>
                                </div>

                                <div id="summary-row-karpet" class="hidden items-start justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-knoll-charcoal">Cuci Karpet</p>
                                        <p id="summary-detail-karpet" class="text-xs text-knoll-ink">0 cm2</p>
                                    </div>
                                    <p id="summary-price-karpet" class="font-mono font-bold text-knoll-charcoal whitespace-nowrap">Rp 0</p>
                                </div>

                                <div class="flex items-start justify-between gap-3 border-t border-knoll-charcoal/10 pt-3">
                                    <div>
                                        <p class="font-bold text-knoll-charcoal">Jemput &amp; Antar</p>
                                        <p id="summary-detail-ongkir" class="text-xs text-knoll-ink">1,5 km</p>
                                    </div>
                                    <p id="summary-price-ongkir" class="font-mono font-bold text-knoll-charcoal whitespace-nowrap">Rp 0</p>
                                </div>

                                <div id="summary-row-diskon" class="hidden items-start justify-between gap-3 rounded-lg bg-knoll-mint-soft px-3 py-2">
                                    <div>
                                        <p class="font-bold text-knoll-charcoal">Diskon Promo</p>
                                        <p id="summary-detail-diskon" class="font-mono text-xs text-knoll-ink"></p>
                                    </div>
                                    <p id="summary-price-diskon" class="font-mono font-bold text-knoll-charcoal whitespace-nowrap">- Rp 0</p>
                                </div>
                            </div>

                            {{-- Input Kode Promo --}}
                            <div class="mt-5 border-t border-dashed border-knoll-charcoal/25 pt-4">
                                <label for="voucher-code-input" class="knoll-label">Kode Promo (opsional)</label>
                                <div class="flex gap-2">
                                    <input
                                        id="voucher-code-input"
                                        type="text"
                                        placeholder="Masukkan kode promo"
                                        class="knoll-input font-mono uppercase"
                                    >
                                    <button type="button" id="btn-apply-voucher" class="knoll-btn-secondary shrink-0 bg-white px-4">
                                        Terapkan
                                    </button>
                                </div>
                                <p id="voucher-feedback" class="mt-2 hidden text-xs font-medium" role="status" aria-live="polite"></p>
                            </div>

                            <div class="mt-5 flex items-baseline justify-between gap-3 rounded-xl border border-knoll-charcoal/20 bg-knoll-blush-soft p-4">
                                <span class="text-sm font-bold text-knoll-charcoal">Total Estimasi</span>
                                <span id="summary-total" class="font-mono text-2xl font-bold text-knoll-charcoal">Rp 0</span>
                            </div>

                            <p class="mt-3 text-xs leading-relaxed text-knoll-ink">
                                Angka ini adalah perkiraan awal. Harga akhir mengikuti penimbangan atau pengukuran ulang saat kurir menjemput.
                            </p>

                            <div class="mt-5 flex flex-col gap-2.5">
                                <button type="button" id="btn-fill-contact" class="knoll-btn-primary w-full">
                                    Jemput Cucian Anda Sekarang ?
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 5. KONTAK KAMI --}}
        <section id="kontak" class="bg-knoll-blush-soft" style="padding-block: clamp(4rem, 8vw, 7rem);">
            <div class="mx-auto max-w-[1280px] px-6">
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <p class="text-xs font-bold text-knoll-ink">Kontak kami</p>
                        <h2 class="mt-1.5 text-2xl font-black tracking-tight text-knoll-charcoal sm:text-3xl">
                            Jadwalkan penjemputan atau tanyakan layanan
                        </h2>
                        <p class="mt-3 max-w-[48ch] text-sm leading-relaxed text-knoll-ink sm:text-base">
                            Hubungi kami langsung lewat WhatsApp untuk respons cepat, atau tinggalkan pesan melalui formulir di samping.
                        </p>

                        <dl class="mt-8 flex flex-col gap-4">
                            <div class="knoll-card flex items-start gap-3.5 p-4">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 shrink-0 text-knoll-charcoal" aria-hidden="true">
                                    <path d="M12 21s-7-5.5-7-11a7 7 0 1 1 14 0c0 5.5-7 11-7 11z" />
                                    <circle cx="12" cy="10" r="2.5" />
                                </svg>
                                <div>
                                    <dt class="text-xs font-bold text-knoll-ink">Alamat Outlet</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-knoll-charcoal">{{ $settings->store_address }}</dd>
                                </div>
                            </div>

                            <div class="knoll-card flex items-start gap-3.5 p-4">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 shrink-0 text-knoll-charcoal" aria-hidden="true">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z" />
                                </svg>
                                <div>
                                    <dt class="text-xs font-bold text-knoll-ink">Telepon &amp; WhatsApp</dt>
                                    <dd class="mt-0.5 font-mono text-sm font-bold text-knoll-charcoal">{{ $settings->store_phone }}</dd>
                                    @if ($settings->whatsappNumber() !== '')
                                        <a href="https://wa.me/{{ $settings->whatsappNumber() }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex min-h-[36px] items-center text-xs font-bold text-knoll-charcoal underline underline-offset-4">
                                            Chat WhatsApp langsung
                                        </a>
                                    @endif
                                </div>
                            </div>

                            <div class="knoll-card flex items-start gap-3.5 p-4">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mt-0.5 shrink-0 text-knoll-charcoal" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="14" rx="2" />
                                    <path d="M3 7l9 6 9-6" />
                                </svg>
                                <div>
                                    <dt class="text-xs font-bold text-knoll-ink">Email &amp; Jam Buka</dt>
                                    <dd class="mt-0.5 text-sm font-medium text-knoll-charcoal">
                                        @if ($settings->store_email)
                                            <a href="mailto:{{ $settings->store_email }}" class="underline underline-offset-4">{{ $settings->store_email }}</a>
                                        @else
                                            -
                                        @endif
                                    </dd>
                                    <dd class="mt-1 text-xs text-knoll-ink">{{ $settings->store_hours }}</dd>
                                </div>
                            </div>
                        </dl>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="knoll-card p-6 sm:p-8">
                            <h3 class="text-lg font-black text-knoll-charcoal">Formulir Pesan &amp; Permintaan Jemput</h3>
                            <p class="mt-1 text-xs text-knoll-ink">Semua kolom bertanda bintang wajib diisi.</p>

                            @if (session('contact_success'))
                                <div class="mt-4 rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                                    {{ session('contact_success') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('contact.store') }}" class="mt-6 flex flex-col gap-4" novalidate x-data="{ sending: false }" @submit="sending = true">
                                @csrf
                                <input type="hidden" name="pickup_address" id="contact-pickup-address" value="{{ old('pickup_address') }}">
                                <input type="hidden" name="estimated_distance_km" id="contact-distance-km" value="{{ old('estimated_distance_km') }}">
                                <input type="hidden" name="estimated_total" id="contact-estimated-total" value="{{ old('estimated_total') }}">

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="contact-name" class="knoll-label">Nama Lengkap *</label>
                                        <input id="contact-name" name="name" type="text" required value="{{ old('name') }}" placeholder="Nama Anda" class="knoll-input">
                                        @error('name')
                                            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="contact-phone" class="knoll-label">No. Telepon / WhatsApp *</label>
                                        <input id="contact-phone" name="phone" type="tel" required value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" class="knoll-input font-mono">
                                        @error('phone')
                                            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                    <div>
                                        <label for="contact-email" class="knoll-label">Email (opsional)</label>
                                        <input id="contact-email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" class="knoll-input">
                                        @error('email')
                                            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="contact-service" class="knoll-label">Kebutuhan Layanan</label>
                                        <select id="contact-service" name="service_type" class="knoll-input">
                                            <option value="baju" @selected(old('service_type') === 'baju')>Cuci Baju</option>
                                            <option value="karpet" @selected(old('service_type') === 'karpet')>Cuci Karpet</option>
                                            <option value="keduanya" @selected(old('service_type') === 'keduanya')>Baju &amp; Karpet</option>
                                            <option value="pertanyaan" @selected(old('service_type') === 'pertanyaan')>Pertanyaan Umum</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label for="contact-message" class="knoll-label">Pesan / Catatan Penjemputan *</label>
                                    <textarea id="contact-message" name="message" rows="5" required placeholder="Tulis alamat lengkap, waktu jemput yang diinginkan, atau detail cucian." class="knoll-input">{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                    <span id="contact-attached-note" class="hidden font-mono text-xs text-knoll-ink"></span>
                                    <button type="submit" :disabled="sending" class="knoll-btn-primary ml-auto disabled:opacity-60">
                                        <span x-show="!sending">Kirim Pesan Sekarang</span>
                                        <span x-show="sending" x-cloak>Mengirim...</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer ringkas sesuai karakter knolling (bukan template 4 kolom) --}}
    <footer class="border-t border-knoll-charcoal/15 bg-knoll-paper">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6 px-6 py-8 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-base font-black text-knoll-charcoal">{{ $settings->store_name }}</p>
                <p class="mt-1 text-xs text-knoll-ink">&copy; {{ now()->year }} {{ $settings->store_name }}. Tarif Rp/kg dan Rp/cm2 dikelola dari panel Admin.</p>
            </div>

            <nav aria-label="Tautan footer" class="flex flex-wrap gap-x-6 gap-y-2 text-xs font-bold text-knoll-charcoal">
                <a href="#beranda" class="min-h-[36px] inline-flex items-center hover:underline">Beranda</a>
                <a href="#promo" class="min-h-[36px] inline-flex items-center hover:underline">Promosi</a>
                <a href="#peta" class="min-h-[36px] inline-flex items-center hover:underline">Peta Jarak</a>
                <a href="#estimasi" class="min-h-[36px] inline-flex items-center hover:underline">Estimasi Berat</a>
                <a href="#kontak" class="min-h-[36px] inline-flex items-center hover:underline">Kontak</a>
                <a href="{{ route('orders.track') }}" class="min-h-[36px] inline-flex items-center hover:underline">Lacak Cucian</a>
                <a href="{{ route('login') }}" class="min-h-[36px] inline-flex items-center hover:underline">Panel Admin</a>
            </nav>
        </div>
    </footer>

    {{-- Toast notifikasi ringan (z-500) --}}
    <div id="toast" role="status" aria-live="polite" class="fixed bottom-5 right-5 z-[500] hidden rounded-xl border border-knoll-charcoal/25 bg-knoll-charcoal px-4 py-3 text-xs font-bold text-knoll-paper shadow-lifted"></div>

    <script>
        window.__LAUNDRY_CONFIG__ = @json($configPayload);
    </script>

    <script>
        (function () {
            const cfg = window.__LAUNDRY_CONFIG__ || {};
            const ROAD_FACTOR = 1.25;

            let activeService = 'baju'; // 'baju' | 'karpet' | 'keduanya'
            let activeBranch = cfg.defaultBranch || {
                name: 'Laundry Mager',
                latitude: -7.96662,
                longitude: 112.632632,
            };
            let userLat = activeBranch.latitude + 0.01;
            let userLng = activeBranch.longitude - 0.008;
            let currentDistanceKm = 1.5;
            let currentOngkir = 0;
            let currentTotal = 0;
            let selectedAddress = '';
            let activePromo = null;
            let latestSummaryText = '';
            let carpetItems = [{ id: 1, length: 150, width: 200 }];
            let nextCarpetId = 2;

            // Referensi elemen DOM
            const elBranchSelect = document.getElementById('branch-select');
            const elSearchForm = document.getElementById('address-search-form');
            const elSearchInput = document.getElementById('address-search');
            const elSearchBtn = document.getElementById('address-search-btn');
            const elSearchStatus = document.getElementById('address-search-status');
            const elSearchResults = document.getElementById('address-search-results');
            const elLocateBtn = document.getElementById('btn-locate-gps');
            const elManualDistance = document.getElementById('manual-distance');
            const elManualSlider = document.getElementById('manual-distance-slider');
            const elMapDistance = document.getElementById('map-distance-display');
            const elMapDuration = document.getElementById('map-duration-display');
            const elMapFee = document.getElementById('map-fee-display');
            const elMapZoneBadge = document.getElementById('map-zone-badge');
            const elMapCoords = document.getElementById('map-coords-display');
            const elMapFallback = document.getElementById('map-fallback-notice');
            const elGmapsDir = document.getElementById('google-maps-dir-link');

            const elPanelBaju = document.getElementById('panel-baju');
            const elPanelKarpet = document.getElementById('panel-karpet');
            const elQtyBaju = document.getElementById('qty-baju');
            const elQtyCelana = document.getElementById('qty-celana');
            const elQtyJaket = document.getElementById('qty-jaket');
            const elBajuKgBadge = document.getElementById('baju-kg-badge');
            const elBajuMinNote = document.getElementById('baju-min-note');
            const elCarpetList = document.getElementById('carpet-items-list');
            const elCarpetAreaBadge = document.getElementById('karpet-area-badge');
            const elAddCarpetBtn = document.getElementById('btn-add-carpet');

            const elRowBaju = document.getElementById('summary-row-baju');
            const elDetailBaju = document.getElementById('summary-detail-baju');
            const elPriceBaju = document.getElementById('summary-price-baju');
            const elRowKarpet = document.getElementById('summary-row-karpet');
            const elDetailKarpet = document.getElementById('summary-detail-karpet');
            const elPriceKarpet = document.getElementById('summary-price-karpet');
            const elDetailOngkir = document.getElementById('summary-detail-ongkir');
            const elPriceOngkir = document.getElementById('summary-price-ongkir');
            const elRowDiskon = document.getElementById('summary-row-diskon');
            const elDetailDiskon = document.getElementById('summary-detail-diskon');
            const elPriceDiskon = document.getElementById('summary-price-diskon');
            const elTotal = document.getElementById('summary-total');

            const elVoucherInput = document.getElementById('voucher-code-input');
            const elVoucherBtn = document.getElementById('btn-apply-voucher');
            const elVoucherFeedback = document.getElementById('voucher-feedback');

            const elFillContactBtn = document.getElementById('btn-fill-contact');
            const elToast = document.getElementById('toast');

            let toastTimer = null;
            function showToast(message) {
                if (!elToast) return;
                elToast.textContent = message;
                elToast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    elToast.classList.add('hidden');
                }, 2600);
            }

            function formatRp(value) {
                return 'Rp ' + Math.round(value || 0).toLocaleString('id-ID');
            }

            function formatNum(value, decimals = 1) {
                return Number(value || 0).toLocaleString('id-ID', {
                    minimumFractionDigits: decimals,
                    maximumFractionDigits: decimals,
                });
            }

            function haversineKm(lat1, lon1, lat2, lon2) {
                const R = 6371;
                const dLat = (lat2 - lat1) * Math.PI / 180;
                const dLon = (lon2 - lon1) * Math.PI / 180;
                const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                    Math.sin(dLon / 2) * Math.sin(dLon / 2);
                const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                return R * c;
            }

            function copyText(text, successMsg) {
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text)
                        .then(() => showToast(successMsg))
                        .catch(() => fallbackCopy(text, successMsg));
                } else {
                    fallbackCopy(text, successMsg);
                }
            }

            function fallbackCopy(text, successMsg) {
                const ta = document.createElement('textarea');
                ta.value = text;
                ta.setAttribute('readonly', '');
                ta.style.position = 'fixed';
                ta.style.opacity = '0';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    showToast(successMsg);
                } catch (_) {
                    showToast('Gagal menyalin teks.');
                }
                document.body.removeChild(ta);
            }

            // Render input daftar karpet
            function renderCarpetRows() {
                elCarpetList.innerHTML = '';
                carpetItems.forEach((item, idx) => {
                    const row = document.createElement('div');
                    row.className = 'grid grid-cols-1 items-end gap-3 rounded-xl border border-knoll-charcoal/15 bg-knoll-mint-soft/60 p-4 sm:grid-cols-12';

                    const area = Math.max(0, Number(item.length) || 0) * Math.max(0, Number(item.width) || 0);
                    row.innerHTML = `
                        <div class="sm:col-span-4">
                            <label for="carpet-len-${item.id}" class="knoll-label">Panjang ${idx + 1} (cm)</label>
                            <input id="carpet-len-${item.id}" type="number" min="0" max="2000" step="1" value="${item.length}" data-carpet-id="${item.id}" data-carpet-field="length" class="knoll-input font-mono">
                        </div>
                        <div class="sm:col-span-4">
                            <label for="carpet-wid-${item.id}" class="knoll-label">Lebar ${idx + 1} (cm)</label>
                            <input id="carpet-wid-${item.id}" type="number" min="0" max="2000" step="1" value="${item.width}" data-carpet-id="${item.id}" data-carpet-field="width" class="knoll-input font-mono">
                        </div>
                        <div class="flex items-center justify-between gap-2 sm:col-span-4">
                            <div>
                                <p class="text-xs font-bold text-knoll-ink">Luas</p>
                                <p id="carpet-row-area-${item.id}" class="font-mono text-sm font-bold text-knoll-charcoal">${area.toLocaleString('id-ID')} cm2</p>
                            </div>
                            ${carpetItems.length > 1 ? `<button type="button" data-remove-carpet="${item.id}" aria-label="Hapus karpet ${idx + 1}" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/20 bg-white text-xs font-bold text-red-700 hover:bg-red-50">Hapus</button>` : ''}
                        </div>
                    `;
                    elCarpetList.appendChild(row);
                });

                elCarpetList.querySelectorAll('input[data-carpet-id]').forEach((input) => {
                    input.addEventListener('input', (e) => {
                        const id = Number(e.target.dataset.carpetId);
                        const field = e.target.dataset.carpetField;
                        const found = carpetItems.find((c) => c.id === id);
                        if (found) {
                            found[field] = Math.max(0, parseFloat(e.target.value) || 0);
                            const rowAreaEl = document.getElementById('carpet-row-area-' + id);
                            if (rowAreaEl) {
                                rowAreaEl.textContent = (found.length * found.width).toLocaleString('id-ID') + ' cm2';
                            }
                            recalculate();
                        }
                    });
                });

                elCarpetList.querySelectorAll('button[data-remove-carpet]').forEach((btn) => {
                    btn.addEventListener('click', (e) => {
                        const id = Number(e.currentTarget.dataset.removeCarpet);
                        carpetItems = carpetItems.filter((c) => c.id !== id);
                        renderCarpetRows();
                        recalculate();
                    });
                });
            }

            // Tab layanan (baju / karpet / keduanya)
            function setActiveService(service) {
                activeService = service;
                document.querySelectorAll('.service-tab').forEach((tab) => {
                    const isSelected = tab.dataset.serviceTab === service;
                    tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                    if (isSelected) {
                        tab.classList.add('border-knoll-charcoal', 'bg-knoll-blue');
                        tab.classList.remove('border-knoll-charcoal/25', 'bg-white');
                    } else {
                        tab.classList.remove('border-knoll-charcoal', 'bg-knoll-blue');
                        tab.classList.add('border-knoll-charcoal/25', 'bg-white');
                    }
                });

                const showBaju = service === 'baju' || service === 'keduanya';
                const showKarpet = service === 'karpet' || service === 'keduanya';
                elPanelBaju.classList.toggle('hidden', !showBaju);
                elPanelKarpet.classList.toggle('hidden', !showKarpet);
                elRowBaju.classList.toggle('hidden', !showBaju);
                elRowKarpet.classList.toggle('hidden', !showKarpet);
                elRowKarpet.classList.toggle('flex', showKarpet);

                recalculate();
            }

            document.querySelectorAll('.service-tab').forEach((tab) => {
                tab.addEventListener('click', () => setActiveService(tab.dataset.serviceTab));
            });

            // Tombol +/- jumlah baju
            document.querySelectorAll('button[data-step-target]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const input = document.getElementById(btn.dataset.stepTarget);
                    if (!input) return;
                    const step = Number(btn.dataset.step) || 0;
                    const nextVal = Math.max(0, (parseInt(input.value, 10) || 0) + step);
                    input.value = nextVal;
                    recalculate();
                });
            });

            [elQtyBaju, elQtyCelana, elQtyJaket].forEach((input) => {
                input.addEventListener('input', recalculate);
            });

            // Preset ukuran karpet
            document.querySelectorAll('button[data-carpet-preset]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const [len, wid] = btn.dataset.carpetPreset.split('x').map(Number);
                    if (carpetItems.length === 0) {
                        carpetItems.push({ id: nextCarpetId++, length: len, width: wid });
                    } else {
                        carpetItems[0].length = len;
                        carpetItems[0].width = wid;
                    }
                    renderCarpetRows();
                    recalculate();
                });
            });

            elAddCarpetBtn.addEventListener('click', () => {
                carpetItems.push({ id: nextCarpetId++, length: 120, width: 180 });
                renderCarpetRows();
                recalculate();
            });

            // Terapkan kode promo
            function applyPromoCode(rawCode) {
                const code = (rawCode || '').trim().toUpperCase();
                elVoucherInput.value = code;
                elVoucherFeedback.classList.remove('hidden', 'text-red-700', 'text-knoll-charcoal');

                if (!code) {
                    activePromo = null;
                    elVoucherFeedback.classList.add('hidden');
                    recalculate();
                    return;
                }

                const promos = Array.isArray(cfg.promotions) ? cfg.promotions : [];
                const found = promos.find((p) => p.code === code);
                if (!found) {
                    activePromo = null;
                    elVoucherFeedback.textContent = 'Kode promo "' + code + '" tidak ditemukan atau sudah tidak aktif.';
                    elVoucherFeedback.classList.add('text-red-700');
                    recalculate();
                    return;
                }

                activePromo = found;
                elVoucherFeedback.textContent = 'Kode ' + found.code + ' aktif (' + found.formattedValue + ').';
                elVoucherFeedback.classList.add('text-knoll-charcoal');
                recalculate();
            }

            elVoucherBtn.addEventListener('click', () => applyPromoCode(elVoucherInput.value));
            elVoucherInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    applyPromoCode(elVoucherInput.value);
                }
            });

            document.querySelectorAll('button[data-copy-code]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    copyText(btn.dataset.copyCode, 'Kode "' + btn.dataset.copyCode + '" disalin.');
                });
            });

            document.querySelectorAll('button[data-apply-promo]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const code = btn.dataset.applyPromo;
                    applyPromoCode(code);
                    showToast('Promo ' + code + ' diterapkan ke kalkulator.');
                    document.getElementById('estimasi')?.scrollIntoView({ behavior: 'smooth' });
                });
            });

            // Perhitungan utama
            function recalculate() {
                const useBaju = activeService === 'baju' || activeService === 'keduanya';
                const useKarpet = activeService === 'karpet' || activeService === 'keduanya';

                // 1. Jarak & ongkir
                const jarak = Math.max(0, Number(currentDistanceKm) || 0);
                const freeKm = Math.max(0, Number(cfg.freeDeliveryKm) || 0);
                const feePerKm = Math.max(0, Number(cfg.deliveryFeePerKm) || 0);
                const maxKm = Math.max(1, Number(cfg.maxDeliveryKm) || 15);
                const speedKmh = Math.max(5, Number(cfg.avgSpeedKmh) || 25);

                const paidKm = Math.max(0, jarak - freeKm);
                currentOngkir = paidKm * feePerKm;
                const estMinutes = jarak === 0 ? 0 : Math.max(3, Math.round((jarak / speedKmh) * 60));

                elMapDistance.textContent = formatNum(jarak, 1) + ' km';
                elMapDuration.textContent = estMinutes + ' menit';
                elMapFee.textContent = currentOngkir === 0 ? 'Gratis' : formatRp(currentOngkir);

                if (jarak > maxKm) {
                    elMapZoneBadge.textContent = 'Di luar radius (' + formatNum(maxKm, 0) + ' km)';
                    elMapZoneBadge.className = 'rounded-lg border border-red-300 bg-red-50 px-2.5 py-1 text-xs font-bold text-red-800';
                } else {
                    elMapZoneBadge.textContent = 'Dalam Jangkauan';
                    elMapZoneBadge.className = 'rounded-lg border border-knoll-charcoal/20 bg-knoll-mint px-2.5 py-1 text-xs font-bold text-knoll-charcoal';
                }

                elDetailOngkir.textContent = currentOngkir === 0
                    ? formatNum(jarak, 1) + ' km (gratis ' + formatNum(freeKm, 1) + ' km pertama)'
                    : formatNum(jarak, 1) + ' km (' + formatNum(paidKm, 1) + ' km x ' + formatRp(feePerKm) + ')';
                elPriceOngkir.textContent = currentOngkir === 0 ? 'Gratis' : formatRp(currentOngkir);

                if (elGmapsDir) {
                    elGmapsDir.href = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${activeBranch.latitude},${activeBranch.longitude}`;
                }

                // 2. Baju (berdasarkan jumlah potong)
                let subtotalBaju = 0;
                let bajuLine = '';
                if (useBaju) {
                    const nBaju = Math.max(0, parseInt(elQtyBaju.value, 10) || 0);
                    const nCelana = Math.max(0, parseInt(elQtyCelana.value, 10) || 0);
                    const nJaket = Math.max(0, parseInt(elQtyJaket.value, 10) || 0);
                    const totalPcs = nBaju + nCelana + nJaket;

                    const rawKg = (nBaju * (cfg.shirtWeightKg || 0.25)) +
                        (nCelana * (cfg.pantsWeightKg || 0.4)) +
                        (nJaket * (cfg.jacketWeightKg || 0.6));
                    const minKg = Math.max(0, Number(cfg.minWeightKg) || 0);
                    const billedKg = totalPcs > 0 ? Math.max(rawKg, minKg) : 0;

                    subtotalBaju = billedKg * (cfg.pricePerKg || 0);
                    elBajuKgBadge.textContent = formatNum(rawKg, 2) + ' kg';
                    elDetailBaju.textContent = `${totalPcs} potong (${formatNum(billedKg, 2)} kg x ${formatRp(cfg.pricePerKg)})`;
                    elPriceBaju.textContent = formatRp(subtotalBaju);

                    if (totalPcs > 0 && rawKg < minKg) {
                        elBajuMinNote.classList.remove('hidden');
                        elBajuMinNote.textContent = `Estimasi berat ${formatNum(rawKg, 2)} kg berada di bawah minimum order. Perhitungan memakai minimum ${formatNum(minKg, 2)} kg.`;
                    } else {
                        elBajuMinNote.classList.add('hidden');
                    }

                    bajuLine = `- Cuci Baju: ${nBaju} atasan, ${nCelana} celana, ${nJaket} jaket (est. ${formatNum(billedKg, 2)} kg) = ${formatRp(subtotalBaju)}\n`;
                }

                // 3. Karpet (berdasarkan cm2)
                let subtotalKarpet = 0;
                let totalCm2 = 0;
                let karpetLine = '';
                if (useKarpet) {
                    const details = [];
                    carpetItems.forEach((c, idx) => {
                        const area = Math.max(0, c.length) * Math.max(0, c.width);
                        totalCm2 += area;
                        details.push(`#${idx + 1} ${c.length}x${c.width} cm`);
                    });
                    subtotalKarpet = totalCm2 * (cfg.pricePerCm2 || 0);
                    const m2 = totalCm2 / 10000;
                    elCarpetAreaBadge.textContent = totalCm2.toLocaleString('id-ID') + ' cm2';
                    elDetailKarpet.textContent = `${totalCm2.toLocaleString('id-ID')} cm2 (${formatNum(m2, 2)} m2)`;
                    elPriceKarpet.textContent = formatRp(subtotalKarpet);
                    karpetLine = `- Cuci Karpet: ${details.join(', ')} (${totalCm2.toLocaleString('id-ID')} cm2) = ${formatRp(subtotalKarpet)}\n`;
                }

                // 4. Diskon promo
                let discountAmount = 0;
                let discountLabel = '';
                const subtotalLaundry = subtotalBaju + subtotalKarpet;
                if (activePromo) {
                    let baseAmount = subtotalLaundry;
                    if (activePromo.appliesTo === 'baju') baseAmount = subtotalBaju;
                    if (activePromo.appliesTo === 'karpet') baseAmount = subtotalKarpet;
                    if (activePromo.appliesTo === 'ongkir') baseAmount = currentOngkir;

                    const qualifiesMin = subtotalLaundry >= (activePromo.minOrderAmount || 0);
                    if (qualifiesMin && baseAmount > 0) {
                        if (activePromo.discountType === 'percentage') {
                            discountAmount = baseAmount * (activePromo.discountValue / 100);
                        } else if (activePromo.discountType === 'fixed') {
                            discountAmount = Math.min(baseAmount, activePromo.discountValue);
                        } else if (activePromo.discountType === 'free_delivery') {
                            discountAmount = currentOngkir;
                        }
                        discountLabel = activePromo.code + ' (' + activePromo.formattedValue + ')';
                        elVoucherFeedback.classList.remove('hidden', 'text-red-700');
                        elVoucherFeedback.classList.add('text-knoll-charcoal');
                        elVoucherFeedback.textContent = 'Promo ' + activePromo.code + ' berhasil diterapkan.';
                    } else if (!qualifiesMin) {
                        elVoucherFeedback.classList.remove('hidden', 'text-knoll-charcoal');
                        elVoucherFeedback.classList.add('text-red-700');
                        elVoucherFeedback.textContent = 'Minimum order untuk ' + activePromo.code + ' adalah ' + formatRp(activePromo.minOrderAmount) + '.';
                    } else {
                        elVoucherFeedback.classList.remove('hidden', 'text-knoll-charcoal');
                        elVoucherFeedback.classList.add('text-red-700');
                        elVoucherFeedback.textContent = 'Promo ' + activePromo.code + ' tidak berlaku untuk layanan yang dipilih saat ini.';
                    }
                }

                let diskonLine = '';
                if (discountAmount > 0) {
                    elRowDiskon.classList.remove('hidden');
                    elRowDiskon.classList.add('flex');
                    elDetailDiskon.textContent = discountLabel;
                    elPriceDiskon.textContent = '- ' + formatRp(discountAmount);
                    diskonLine = `- Promo (${discountLabel}): -${formatRp(discountAmount)}\n`;
                } else {
                    elRowDiskon.classList.add('hidden');
                    elRowDiskon.classList.remove('flex');
                }

                currentTotal = Math.max(0, subtotalLaundry + currentOngkir - discountAmount);
                elTotal.textContent = formatRp(currentTotal);

                const addrLine = selectedAddress ? `- Alamat titik jemput: ${selectedAddress}\n` : '';
                latestSummaryText =
`Halo ${cfg.storeName || 'Laundry Mager'}, saya ingin menjadwalkan penjemputan cucian:

- Outlet: ${activeBranch.name}
${addrLine}- Koordinat: ${userLat.toFixed(5)}, ${userLng.toFixed(5)}
- Perkiraan jarak: ${formatNum(jarak, 1)} km (~${estMinutes} menit)
${bajuLine}${karpetLine}- Biaya jemput-antar: ${currentOngkir === 0 ? 'Gratis' : formatRp(currentOngkir)}
${diskonLine}Total estimasi: ${formatRp(currentTotal)}

Mohon konfirmasi jadwal penjemputan. Terima kasih.`;
            }

            // Sinkronisasi jarak manual
            elManualSlider.addEventListener('input', (e) => {
                currentDistanceKm = Math.max(0, parseFloat(e.target.value) || 0);
                elManualDistance.value = currentDistanceKm.toFixed(1);
                recalculate();
            });
            elManualDistance.addEventListener('input', (e) => {
                currentDistanceKm = Math.max(0, parseFloat(e.target.value) || 0);
                elManualSlider.value = Math.min(Number(elManualSlider.max), currentDistanceKm);
                recalculate();
            });

            // Isi form kontak otomatis dari hasil kalkulator
            elFillContactBtn.addEventListener('click', () => {
                document.getElementById('contact-pickup-address').value = selectedAddress || `Koordinat ${userLat.toFixed(5)}, ${userLng.toFixed(5)}`;
                document.getElementById('contact-distance-km').value = currentDistanceKm.toFixed(2);
                document.getElementById('contact-estimated-total').value = Math.round(currentTotal);
                document.getElementById('contact-service').value = activeService;
                document.getElementById('contact-message').value = latestSummaryText;

                const attachedNote = document.getElementById('contact-attached-note');
                if (attachedNote) {
                    attachedNote.textContent = `Estimasi terlampir: ${formatNum(currentDistanceKm, 1)} km / ${formatRp(currentTotal)}`;
                    attachedNote.classList.remove('hidden');
                }

                showToast('Ringkasan estimasi dimasukkan ke form kontak.');
                document.getElementById('kontak')?.scrollIntoView({ behavior: 'smooth' });
            });

            // Inisialisasi Peta Leaflet.js (tunggu script defer selesai)
            let map = null;
            let storeMarker = null;
            let userMarker = null;
            let routeLine = null;

            function updateCoords(lat, lng, fitView = false) {
                userLat = lat;
                userLng = lng;
                elMapCoords.textContent = `${lat.toFixed(5)}, ${lng.toFixed(5)}`;

                if (userMarker && routeLine) {
                    userMarker.setLatLng([lat, lng]);
                    routeLine.setLatLngs([[activeBranch.latitude, activeBranch.longitude], [lat, lng]]);
                    if (fitView && map) {
                        const bounds = L.latLngBounds([[activeBranch.latitude, activeBranch.longitude], [lat, lng]]);
                        map.fitBounds(bounds, { padding: [48, 48], maxZoom: 15 });
                    }
                }

                const straightKm = haversineKm(activeBranch.latitude, activeBranch.longitude, lat, lng);
                currentDistanceKm = Math.round(straightKm * ROAD_FACTOR * 10) / 10;
                elManualDistance.value = currentDistanceKm.toFixed(1);
                elManualSlider.value = Math.min(Number(elManualSlider.max), currentDistanceKm);
                recalculate();
            }

            let mapInitAttempts = 0;

            function initMap() {
                if (typeof L === 'undefined') {
                    if (mapInitAttempts < 8) {
                        mapInitAttempts++;
                        setTimeout(initMap, 250);
                        return;
                    }
                    elMapFallback.classList.remove('hidden');
                    return;
                }

                const mapEl = document.getElementById('pickup-map');
                if (!mapEl) return;

                map = L.map('pickup-map', {
                    center: [(activeBranch.latitude + userLat) / 2, (activeBranch.longitude + userLng) / 2],
                    zoom: 14,
                    scrollWheelZoom: false,
                });

                const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors',
                    maxZoom: 19,
                });

                tileLayer.on('tileerror', () => {
                    elMapFallback.classList.remove('hidden');
                });
                tileLayer.on('tileload', () => {
                    elMapFallback.classList.add('hidden');
                });
                tileLayer.addTo(map);

                const storeIcon = L.divIcon({
                    className: '',
                    html: '<div style="width:20px;height:20px;background:#D0F0C0;border:3px solid #2D2D2D;border-radius:9999px;box-shadow:0 3px 8px rgba(45,45,45,0.3);"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10],
                });

                const userIcon = L.divIcon({
                    className: '',
                    html: '<div style="width:22px;height:22px;background:#F6D0D6;border:3px solid #2D2D2D;border-radius:9999px;box-shadow:0 3px 10px rgba(45,45,45,0.35);cursor:grab;"></div>',
                    iconSize: [22, 22],
                    iconAnchor: [11, 11],
                });

                storeMarker = L.marker([activeBranch.latitude, activeBranch.longitude], { icon: storeIcon })
                    .addTo(map)
                    .bindPopup(`<strong>${activeBranch.name}</strong>`);

                userMarker = L.marker([userLat, userLng], { icon: userIcon, draggable: true })
                    .addTo(map)
                    .bindPopup('<strong>Titik Rumah Anda</strong><br>Geser pin atau klik area lain.');

                routeLine = L.polyline([[activeBranch.latitude, activeBranch.longitude], [userLat, userLng]], {
                    color: '#2D2D2D',
                    weight: 3,
                    dashArray: '6, 8',
                    opacity: 0.75,
                }).addTo(map);

                map.on('click', (e) => {
                    selectedAddress = '';
                    updateCoords(e.latlng.lat, e.latlng.lng, false);
                });

                userMarker.on('dragend', () => {
                    const pos = userMarker.getLatLng();
                    selectedAddress = '';
                    updateCoords(pos.lat, pos.lng, false);
                });

                updateCoords(userLat, userLng, true);
                setTimeout(() => map?.invalidateSize(), 150);
            }

            // Ganti cabang outlet
            if (elBranchSelect) {
                elBranchSelect.addEventListener('change', (e) => {
                    const val = e.target.value;
                    if (val === 'default') {
                        activeBranch = cfg.defaultBranch;
                    } else {
                        const found = (cfg.branches || []).find((b) => String(b.id) === val);
                        if (found) activeBranch = found;
                    }
                    if (storeMarker) {
                        storeMarker.setLatLng([activeBranch.latitude, activeBranch.longitude]);
                        storeMarker.setPopupContent(`<strong>${activeBranch.name}</strong>`);
                    }
                    updateCoords(userLat, userLng, true);
                });
            }

            // Pencarian alamat via Nominatim OpenStreetMap
            elSearchForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const query = elSearchInput.value.trim();
                elSearchResults.innerHTML = '';
                elSearchResults.classList.add('hidden');

                if (query.length < 3) {
                    elSearchStatus.classList.remove('hidden');
                    elSearchStatus.textContent = 'Ketik minimal 3 huruf nama jalan atau kawasan.';
                    return;
                }

                elSearchBtn.disabled = true;
                elSearchStatus.classList.remove('hidden');
                elSearchStatus.textContent = 'Mencari alamat...';

                try {
                    const url = `https://nominatim.openstreetmap.org/search?format=json&limit=5&countrycodes=id&q=${encodeURIComponent(query)}`;
                    const resp = await fetch(url, { headers: { Accept: 'application/json' } });
                    if (!resp.ok) throw new Error('Network');
                    const data = await resp.json();

                    if (!Array.isArray(data) || data.length === 0) {
                        elSearchStatus.textContent = 'Alamat tidak ditemukan. Coba kata kunci lebih umum atau klik langsung di peta.';
                        return;
                    }

                    elSearchStatus.textContent = `Ditemukan ${data.length} hasil. Pilih salah satu:`;
                    elSearchResults.classList.remove('hidden');
                    data.forEach((item) => {
                        const li = document.createElement('li');
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'w-full px-3.5 py-2.5 text-left text-xs text-knoll-charcoal hover:bg-knoll-blue/40';
                        btn.textContent = item.display_name;
                        btn.addEventListener('click', () => {
                            selectedAddress = item.display_name;
                            elSearchInput.value = item.display_name;
                            elSearchResults.classList.add('hidden');
                            elSearchStatus.textContent = 'Titik penjemputan diperbarui.';
                            updateCoords(parseFloat(item.lat), parseFloat(item.lon), true);
                        });
                        li.appendChild(btn);
                        elSearchResults.appendChild(li);
                    });
                } catch (_) {
                    elSearchStatus.textContent = 'Pencarian alamat sedang tidak tersedia. Klik langsung pada peta atau atur jarak manual.';
                } finally {
                    elSearchBtn.disabled = false;
                }
            });

            // Tombol GPS
            elLocateBtn.addEventListener('click', () => {
                elSearchStatus.classList.remove('hidden');
                if (!navigator.geolocation) {
                    elSearchStatus.textContent = 'Browser Anda tidak mendukung fitur GPS.';
                    return;
                }
                elLocateBtn.disabled = true;
                elSearchStatus.textContent = 'Membaca koordinat GPS perangkat Anda...';

                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        selectedAddress = 'Lokasi GPS perangkat';
                        updateCoords(pos.coords.latitude, pos.coords.longitude, true);
                        elSearchStatus.textContent = 'Titik lokasi GPS berhasil ditemukan.';
                        elLocateBtn.disabled = false;
                    },
                    (err) => {
                        if (err && err.code === 1) {
                            elSearchStatus.textContent = 'Izin lokasi ditolak browser. Aktifkan izin lokasi (gunakan localhost/HTTPS) atau klik peta langsung.';
                        } else if (err && err.code === 3) {
                            elSearchStatus.textContent = 'Waktu baca GPS habis. Silakan coba lagi atau klik langsung di peta.';
                        } else {
                            elSearchStatus.textContent = 'Lokasi perangkat tidak tersedia. Silakan klik atau geser pin di peta.';
                        }
                        elLocateBtn.disabled = false;
                    },
                    { enableHighAccuracy: true, timeout: 8000 }
                );
            });

            // Reveal ringan saat scroll (sesuai MOTION dial & prefers-reduced-motion)
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                document.querySelectorAll('.knoll-reveal').forEach((el) => observer.observe(el));
            } else {
                document.querySelectorAll('.knoll-reveal').forEach((el) => el.classList.add('is-visible'));
            }

            // Boot awal
            renderCarpetRows();
            updateCoords(userLat, userLng, false);

            if (document.readyState === 'complete') {
                initMap();
            } else {
                window.addEventListener('load', initMap);
            }
        })();
    </script>
</body>
</html>
