<nav x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-0 z-[100] border-b border-knoll-charcoal/15 bg-knoll-paper/95">
    @php
        $navUser = Auth::user();
        $isOwner = $navUser?->hasGlobalRole('owner');
        $isManager = $navUser?->hasAnyRole('owner', 'admin_cabang');
        $isCourier = $navUser?->hasAnyRole('kurir');
        $unreadCourierNotifs = $isCourier ? $navUser->unreadOrderNotificationsCount() : 0;
    @endphp
    <!-- Menu Navigasi Utama -->
    <div class="mx-auto max-w-[1280px] px-6">
        <div class="flex h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-5">
                <!-- Logo Laundry Mager -->
                <a href="{{ route('dashboard') }}" class="inline-flex min-h-[44px] shrink-0 items-center gap-2.5 text-base font-black tracking-tight text-knoll-charcoal">
                    <svg width="26" height="26" viewBox="0 0 28 28" aria-hidden="true" class="shrink-0">
                        <rect x="2" y="2" width="11" height="11" rx="3" fill="#F6D0D6" stroke="#2D2D2D" stroke-width="1.5" />
                        <rect x="15" y="2" width="11" height="11" rx="3" fill="#CBE4F0" stroke="#2D2D2D" stroke-width="1.5" />
                        <rect x="2" y="15" width="11" height="11" rx="3" fill="#D0F0C0" stroke="#2D2D2D" stroke-width="1.5" />
                        <rect x="15" y="15" width="11" height="11" rx="3" fill="#E6E6FA" stroke="#2D2D2D" stroke-width="1.5" />
                    </svg>
                    <span>Laundry Mager</span>
                </a>

                <!-- Tautan Desktop -->
                <div class="hidden items-center gap-1 lg:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if ($isManager)
                        <x-nav-link :href="route('branch.orders.index')" :active="request()->routeIs('branch.orders.*')">
                            Pesanan
                        </x-nav-link>
                        <x-nav-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                            Tarif
                        </x-nav-link>
                        <x-nav-link :href="route('admin.promotions.index')" :active="request()->routeIs('admin.promotions.*')">
                            Promosi
                        </x-nav-link>
                        <x-nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')">
                            Pesan
                        </x-nav-link>
                    @endif

                    @if ($isOwner)
                        <x-nav-link :href="route('branches.index')" :active="request()->routeIs('branches.*')">
                            Cabang
                        </x-nav-link>
                        <x-nav-link :href="route('owner.employees.index')" :active="request()->routeIs('owner.employees.*')">
                            Karyawan
                        </x-nav-link>
                    @endif

                    @if ($isCourier)
                        <x-nav-link :href="route('courier.orders.index')" :active="request()->routeIs('courier.*')">
                            <span>Tugas Kurir</span>
                            @if ($unreadCourierNotifs > 0)
                                <span class="ml-1.5 inline-flex min-w-[20px] items-center justify-center rounded-md border border-knoll-charcoal/25 bg-knoll-blush px-1.5 font-mono text-[11px] font-bold text-knoll-charcoal">
                                    {{ $unreadCourierNotifs }}
                                </span>
                            @endif
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Dropdown Akun Desktop -->
            <div class="hidden items-center gap-2 lg:flex">
                <a href="{{ route('home') }}" class="inline-flex min-h-[38px] items-center rounded-xl px-3 text-xs font-bold text-knoll-ink hover:bg-knoll-blush-soft hover:text-knoll-charcoal">
                    Landing Page
                </a>
                <x-dropdown align="right" width="48" contentClasses="py-1.5 bg-knoll-paper">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex min-h-[44px] items-center gap-2 rounded-xl border border-knoll-charcoal/20 bg-white px-3.5 py-2 text-sm font-bold text-knoll-charcoal transition hover:bg-knoll-blue/40">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-lg border border-knoll-charcoal/20 bg-knoll-lavender font-mono text-xs font-bold text-knoll-charcoal" aria-hidden="true">
                                {{ strtoupper(substr($navUser->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[140px] truncate">{{ $navUser->name }}</span>
                            <svg class="h-4 w-4 shrink-0 text-knoll-ink" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Akun
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Tombol Menu Mobile -->
            <div class="flex items-center lg:hidden">
                <button
                    type="button"
                    @click="open = ! open"
                    :aria-expanded="open.toString()"
                    aria-label="Buka atau tutup menu navigasi"
                    class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded-xl border border-knoll-charcoal/20 bg-white text-knoll-charcoal hover:bg-knoll-blue/40"
                >
                    <svg x-show="!open" class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" x-cloak class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menu Navigasi Mobile -->
    <div x-show="open" x-cloak class="border-t border-knoll-charcoal/15 bg-knoll-paper lg:hidden">
        <div class="space-y-1 px-4 py-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>
            @if ($isManager)
                <x-responsive-nav-link :href="route('branch.orders.index')" :active="request()->routeIs('branch.orders.*')">
                    Pesanan Cabang
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.settings.edit')" :active="request()->routeIs('admin.settings.*')">
                    Tarif &amp; Outlet
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.promotions.index')" :active="request()->routeIs('admin.promotions.*')">
                    Promosi
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')">
                    Pesan Masuk
                </x-responsive-nav-link>
            @endif
            @if ($isOwner)
                <x-responsive-nav-link :href="route('branches.index')" :active="request()->routeIs('branches.*')">
                    Manajemen Cabang
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('owner.employees.index')" :active="request()->routeIs('owner.employees.*')">
                    Manajemen Karyawan
                </x-responsive-nav-link>
            @endif
            @if ($isCourier)
                <x-responsive-nav-link :href="route('courier.orders.index')" :active="request()->routeIs('courier.*')">
                    Tugas Kurir ({{ $unreadCourierNotifs }} baru)
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('home')" :active="false">
                Landing Page
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-knoll-charcoal/15 px-4 py-3">
            <div class="px-3">
                <div class="text-sm font-bold text-knoll-charcoal">{{ $navUser->name }}</div>
                <div class="font-mono text-xs text-knoll-ink">{{ $navUser->email }}</div>
            </div>

            <div class="mt-2 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                    Profil Akun
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" :active="false"
                            onclick="event.preventDefault(); this.closest('form').submit();">
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
