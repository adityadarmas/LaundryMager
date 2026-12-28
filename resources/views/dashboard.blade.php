<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-bold text-knoll-ink">
                    {{ $roleLabel }} · Ringkasan outlet
                </p>
                <h1 class="mt-1 text-2xl font-black tracking-tight text-knoll-charcoal">
                    Halo, {{ $user->name }}
                </h1>
            </div>

            @if ($isManager)
                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('branch.orders.create') }}" class="knoll-btn-secondary bg-white text-xs">
                        Terima Pesanan
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="knoll-btn-primary text-xs">
                        Atur Tarif Rp/kg &amp; Rp/cm2
                    </a>
                </div>
            @elseif ($role === 'kurir')
                <a href="{{ route('courier.orders.index') }}" class="knoll-btn-primary text-xs">
                    Buka Tugas Kurir
                </a>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1280px] space-y-8 px-6 py-8">
        @if (session('success'))
            <div class="rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($isManager)
            {{-- Grafik Rekap Perolehan (Owner: Total + per cabang | Admin Cabang: Perolehan cabangnya) --}}
            @if ($revenueChart)
                <x-revenue-chart
                    :chart="$revenueChart"
                    :title="$role === 'owner' ? 'Rekap Grafik Perolehan Total' : 'Rekap Grafik Perolehan Cabang'"
                    :subtitle="$role === 'owner' ? 'Gabungan pendapatan pesanan selesai seluruh cabang (7 hari terakhir).' : 'Pendapatan pesanan selesai di cabang tugas Anda (7 hari terakhir).'"
                    :show-branches="$role === 'owner'"
                />
            @endif

            {{-- Baris 1: Split asimetris - Kartu status operasional (7 col) & Kartu tarif aktif (5 col) --}}
            <section aria-label="Ringkasan data operasional" class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:col-span-7">
                    <a href="{{ route('branch.orders.index') }}" class="knoll-card flex flex-col justify-between bg-knoll-blue/70 p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lifted">
                        <span class="text-sm font-bold text-knoll-charcoal">Pesanan Berjalan</span>
                        <div class="mt-4">
                            <p class="font-mono text-3xl font-bold text-knoll-charcoal">{{ $stats['active_orders'] }}</p>
                            <p class="mt-1 text-xs text-knoll-ink">Pilih kurir, pantau cuci &amp; pengantaran</p>
                        </div>
                    </a>

                    <a href="{{ route('admin.messages.index') }}" class="knoll-card flex flex-col justify-between bg-knoll-lavender p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lifted">
                        <span class="text-sm font-bold text-knoll-charcoal">Pesan Belum Dibaca</span>
                        <div class="mt-4">
                            <p class="font-mono text-3xl font-bold text-knoll-charcoal">{{ $stats['unread_messages'] }}</p>
                            <p class="mt-1 text-xs text-knoll-ink">
                                Dari total <strong class="font-mono text-knoll-charcoal">{{ $stats['total_messages'] }}</strong> pesan kontak
                            </p>
                        </div>
                    </a>

                    <a href="{{ route('admin.promotions.index') }}" class="knoll-card flex flex-col justify-between bg-knoll-mint-soft p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lifted">
                        <span class="text-sm font-bold text-knoll-charcoal">Promo Aktif</span>
                        <div class="mt-4">
                            <p class="font-mono text-3xl font-bold text-knoll-charcoal">{{ $stats['active_promotions'] }}</p>
                            <p class="mt-1 text-xs text-knoll-ink">
                                Dari <strong class="font-mono text-knoll-charcoal">{{ $stats['total_promotions'] }}</strong> kode promo
                            </p>
                        </div>
                    </a>

                    @if ($role === 'owner')
                        <a href="{{ route('branches.index') }}" class="knoll-card flex flex-col justify-between bg-knoll-blush p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lifted">
                            <span class="text-sm font-bold text-knoll-charcoal">Cabang Aktif</span>
                            <div class="mt-4">
                                <p class="font-mono text-3xl font-bold text-knoll-charcoal">{{ $stats['active_branches'] }}</p>
                                <p class="mt-1 text-xs text-knoll-ink">Dari {{ $stats['total_branches'] }} cabang terdaftar</p>
                            </div>
                        </a>

                        <a href="{{ route('owner.employees.index') }}" class="knoll-card flex flex-wrap items-center justify-between gap-3 bg-knoll-paper p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lifted sm:col-span-2">
                            <div>
                                <span class="text-sm font-bold text-knoll-charcoal">Manajemen Karyawan &amp; Kurir</span>
                                <p class="mt-0.5 text-xs text-knoll-ink">Kelola akun Admin Cabang, Kurir, dan Kasir serta penempatan cabang.</p>
                            </div>
                            <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blue px-3 py-1.5 text-xs font-bold text-knoll-charcoal">Kelola Karyawan</span>
                        </a>
                    @else
                        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="knoll-card flex flex-col justify-between bg-knoll-blush p-5 transition duration-200 hover:-translate-y-0.5 hover:shadow-lifted">
                            <span class="text-sm font-bold text-knoll-charcoal">Landing Page</span>
                            <p class="mt-4 text-xs font-bold text-knoll-charcoal underline underline-offset-4">Buka halaman publik</p>
                        </a>
                    @endif
                </div>

                {{-- Kartu Tarif Aktif (matte paper knolling tag) --}}
                <div class="knoll-card flex flex-col justify-between p-6 lg:col-span-5">
                    <div>
                        <div class="flex items-center justify-between border-b border-dashed border-knoll-charcoal/25 pb-3">
                            <div>
                                <p class="text-xs font-bold text-knoll-ink">Kartu tarif aktif</p>
                                <h2 class="mt-0.5 text-lg font-black text-knoll-charcoal">
                                    {{ $setting?->store_name ?? 'Laundry Mager' }}
                                </h2>
                            </div>
                            <a href="{{ route('admin.settings.edit') }}" class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blue/40 px-3 py-1.5 text-xs font-bold text-knoll-charcoal hover:bg-knoll-blue">
                                Ubah
                            </a>
                        </div>

                        @if ($setting)
                            <dl class="mt-4 space-y-3 text-sm">
                                <div class="flex items-baseline justify-between gap-3 border-b border-knoll-charcoal/10 pb-2.5">
                                    <dt class="font-bold text-knoll-ink">Cuci Baju (per kg)</dt>
                                    <dd class="font-mono text-lg font-bold text-knoll-charcoal">
                                        Rp {{ number_format($setting->price_per_kg, 0, ',', '.') }}
                                    </dd>
                                </div>
                                <div class="flex items-baseline justify-between gap-3 border-b border-knoll-charcoal/10 pb-2.5">
                                    <dt class="font-bold text-knoll-ink">Cuci Karpet (per cm2)</dt>
                                    <dd class="font-mono text-lg font-bold text-knoll-charcoal">
                                        Rp {{ rtrim(rtrim(number_format($setting->price_per_cm2, 4, ',', '.'), '0'), ',') }}
                                    </dd>
                                </div>
                                <div class="flex items-baseline justify-between gap-3 border-b border-knoll-charcoal/10 pb-2.5">
                                    <dt class="text-xs font-bold text-knoll-ink">Batas Jemput Kurir</dt>
                                    <dd class="font-mono text-xs font-bold text-knoll-charcoal">
                                        Maks. {{ $setting->courier_pickup_deadline_minutes ?? 30 }} menit
                                    </dd>
                                </div>
                                <div class="flex items-baseline justify-between gap-3">
                                    <dt class="text-xs font-bold text-knoll-ink">Ongkir Jemput</dt>
                                    <dd class="font-mono text-xs font-bold text-knoll-charcoal">
                                        Gratis {{ rtrim(rtrim(number_format($setting->free_delivery_km, 1, ',', '.'), '0'), ',') }} km, lalu Rp {{ number_format($setting->delivery_fee_per_km, 0, ',', '.') }}/km
                                    </dd>
                                </div>
                            </dl>
                        @endif
                    </div>

                    <p class="mt-5 rounded-lg bg-knoll-blush-soft px-3 py-2 text-xs text-knoll-ink">
                        Batas waktu penjemputan kurir hanya dapat diubah oleh akun <strong>Owner</strong>.
                    </p>
                </div>
            </section>

            {{-- Baris 2: Pesanan terbaru (7 col) & Pesan masuk (5 col) --}}
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="knoll-card p-6 lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-dashed border-knoll-charcoal/20 pb-4">
                        <div>
                            <p class="text-xs font-bold text-knoll-ink">Operasional</p>
                            <h2 class="mt-0.5 text-lg font-black text-knoll-charcoal">Pesanan Terbaru</h2>
                        </div>
                        <a href="{{ route('branch.orders.index') }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Lihat semua</a>
                    </div>

                    @if ($recentOrders->isEmpty())
                        <div class="mt-5 rounded-xl border border-dashed border-knoll-charcoal/25 bg-knoll-blue/25 p-6 text-center">
                            <p class="text-sm font-bold text-knoll-charcoal">Belum ada pesanan tercatat</p>
                            <p class="mt-1 text-xs text-knoll-ink">Terima pesanan baru untuk mengirim notifikasi ke kurir cabang.</p>
                            <a href="{{ route('branch.orders.create') }}" class="knoll-btn-primary mt-4 text-xs">Terima Pesanan Pertama</a>
                        </div>
                    @else
                        <div class="mt-3 divide-y divide-knoll-charcoal/10">
                            @foreach ($recentOrders as $order)
                                <a href="{{ route('branch.orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-3 py-3.5 transition hover:bg-knoll-blush-soft/40">
                                    <div>
                                        <p class="text-sm font-bold text-knoll-charcoal">
                                            <span class="font-mono text-xs">{{ $order->order_code }}</span>
                                            {{ $order->customer_name }}
                                        </p>
                                        <p class="text-xs text-knoll-ink">
                                            {{ $order->branch?->name }} | Kurir: {{ $order->courier?->name ?? 'Belum dipilih' }}
                                        </p>
                                    </div>
                                    <span class="rounded-lg border px-2.5 py-1 text-xs font-bold {{ $order->statusBadgeClasses() }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="knoll-card p-6 lg:col-span-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-dashed border-knoll-charcoal/20 pb-4">
                        <div>
                            <p class="text-xs font-bold text-knoll-ink">Inbox kontak</p>
                            <h2 class="mt-0.5 text-lg font-black text-knoll-charcoal">Pesan Masuk Terbaru</h2>
                        </div>
                        <a href="{{ route('admin.messages.index') }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Lihat semua</a>
                    </div>

                    @if ($recentMessages->isEmpty())
                        <p class="mt-5 rounded-xl border border-dashed border-knoll-charcoal/25 bg-knoll-blush-soft/50 p-6 text-center text-xs text-knoll-ink">
                            Belum ada pesan dari form kontak landing page.
                        </p>
                    @else
                        <div class="mt-3 divide-y divide-knoll-charcoal/10">
                            @foreach ($recentMessages as $msg)
                                <article class="py-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="text-sm font-bold text-knoll-charcoal">{{ $msg->name }}</p>
                                        <a href="{{ route('branch.orders.create', ['contact_message_id' => $msg->id]) }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Proses Order</a>
                                    </div>
                                    <p class="mt-0.5 line-clamp-2 text-xs text-knoll-ink">{{ $msg->message }}</p>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </section>
        @elseif ($role === 'kurir')
            {{-- Dashboard khusus Role Kurir --}}
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <a href="{{ route('courier.orders.index') }}" class="knoll-card bg-knoll-blush p-6 transition hover:-translate-y-0.5 hover:shadow-lifted">
                    <p class="text-sm font-bold text-knoll-charcoal">Notifikasi Pesanan Baru</p>
                    <p class="mt-3 font-mono text-4xl font-bold text-knoll-charcoal">{{ $stats['courier_unread'] }}</p>
                    <p class="mt-1 text-xs text-knoll-ink">Pesanan masuk di cabang Anda yang belum dibuka</p>
                </a>

                <a href="{{ route('courier.orders.index') }}" class="knoll-card bg-knoll-blue/70 p-6 transition hover:-translate-y-0.5 hover:shadow-lifted">
                    <p class="text-sm font-bold text-knoll-charcoal">Tugas Aktif Anda</p>
                    <p class="mt-3 font-mono text-4xl font-bold text-knoll-charcoal">{{ $stats['courier_active'] }}</p>
                    <p class="mt-1 text-xs text-knoll-ink">Penjemputan, ukur ulang, dan pengantaran berjalan</p>
                </a>
            </section>
        @else
            <section class="knoll-card max-w-2xl p-6 sm:p-8">
                <p class="text-xs font-bold text-knoll-ink">Akun staf</p>
                <h2 class="mt-1 text-xl font-black text-knoll-charcoal">Selamat datang di {{ config('app.name', 'Laundry Mager') }}</h2>
                <p class="mt-2 text-sm leading-relaxed text-knoll-ink">
                    Anda masuk sebagai <strong class="text-knoll-charcoal">{{ $roleLabel }}</strong>.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('profile.edit') }}" class="knoll-btn-primary text-xs">Profil Akun</a>
                    <a href="{{ route('home') }}" class="knoll-btn-secondary bg-white text-xs">Lihat Landing Page</a>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
