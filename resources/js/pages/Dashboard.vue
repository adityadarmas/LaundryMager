<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import type { BreadcrumbItem, SharedData } from '@/types';
import { Head, usePage } from '@inertiajs/vue3';
import {
    ArrowDownRight,
    ArrowRight,
    ArrowUpRight,
    Bell,
    CalendarDays,
    Check,
    ChevronDown,
    Clock3,
    MapPin,
    MoreHorizontal,
    PackageCheck,
    Plus,
    Search,
    Shirt,
    Sparkles,
    Truck,
    Wallet,
} from 'lucide-vue-next';
import { computed } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [{ title: 'Dashboard', href: '/dashboard' }];
const page = usePage<{ auth: SharedData['auth'] } & Record<string, unknown>>();
const firstName = computed(() => page.props.auth.user?.name?.split(' ')[0] || 'Admin');

const stats = [
    { label: 'Pendapatan hari ini', value: 'Rp 2.450.000', change: '+12,8%', positive: true, icon: Wallet, tone: 'mint' },
    { label: 'Pesanan aktif', value: '38', change: '+4 pesanan', positive: true, icon: Shirt, tone: 'blue' },
    { label: 'Menunggu pickup', value: '7', change: '2 perlu dijemput', positive: false, icon: Truck, tone: 'amber' },
    { label: 'Selesai hari ini', value: '24', change: '+8,2%', positive: true, icon: PackageCheck, tone: 'violet' },
];

const orders = [
    {
        code: 'LM-240812-038',
        customer: 'Nadia Putri',
        service: 'Cuci & Setrika · 4 kg',
        total: 'Rp 32.000',
        status: 'Sedang dicuci',
        tone: 'blue',
        initials: 'NP',
        color: 'bg-[#eaf0ff] text-[#5369c8]',
    },
    {
        code: 'LM-240812-037',
        customer: 'Rizky Pratama',
        service: 'Setrika saja · 3 kg',
        total: 'Rp 18.000',
        status: 'Siap diambil',
        tone: 'green',
        initials: 'RP',
        color: 'bg-[#fff0e8] text-[#c8784d]',
    },
    {
        code: 'LM-240812-036',
        customer: 'Siti Rahma',
        service: 'Express · 2 kg',
        total: 'Rp 28.000',
        status: 'Menunggu',
        tone: 'amber',
        initials: 'SR',
        color: 'bg-[#f3eaff] text-[#875cc2]',
    },
    {
        code: 'LM-240812-035',
        customer: 'Dimas Saputra',
        service: 'Cuci kering · 5 kg',
        total: 'Rp 40.000',
        status: 'Dalam pengantaran',
        tone: 'violet',
        initials: 'DS',
        color: 'bg-[#e7f5f2] text-[#3b9682]',
    },
];

const statusSummary = [
    { label: 'Menunggu', count: 8, percent: '21%', color: 'bg-[#f3ad56]' },
    { label: 'Sedang diproses', count: 14, percent: '37%', color: 'bg-[#7392e7]' },
    { label: 'Siap diambil', count: 10, percent: '26%', color: 'bg-[#55b59b]' },
    { label: 'Dalam pengantaran', count: 6, percent: '16%', color: 'bg-[#ad83df]' },
];

const pickups = [
    { name: 'Ayu Lestari', address: 'Jl. Melati No. 18', distance: '1,2 km', time: '10.30', initials: 'AL', color: 'bg-[#f2eaff] text-[#875cc2]' },
    {
        name: 'Budi Santoso',
        address: 'Perum Griya Asri Blok C2',
        distance: '2,8 km',
        time: '11.00',
        initials: 'BS',
        color: 'bg-[#eaf0ff] text-[#5369c8]',
    },
    { name: 'Maya Anindya', address: 'Jl. Kenanga No. 6', distance: '0,7 km', time: '11.30', initials: 'MA', color: 'bg-[#fff0e8] text-[#c8784d]' },
];

const chartPoints = '0,112 45,97 90,103 135,73 180,84 225,52 270,63 315,34 360,45 405,17';
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <main class="min-h-full bg-[#f7f8fa] px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-[1440px] flex-col gap-6">
                <section class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                    <div class="flex flex-col gap-1">
                        <div class="flex items-center gap-2">
                            <h1 class="text-2xl font-semibold tracking-tight text-[#202b36]">
                                Selamat pagi, {{ firstName }} <span aria-hidden="true">👋</span>
                            </h1>
                            <span class="rounded-full bg-[#e7f5ef] px-2.5 py-1 text-[11px] font-semibold text-[#36836b]">OWNER</span>
                        </div>
                        <p class="text-sm text-[#89939e]">Berikut ringkasan operasional Laundry Maul hari ini.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <label class="relative">
                            <Search class="absolute left-3 top-1/2 size-4 -translate-y-1/2 text-[#98a2ad]" />
                            <input
                                aria-label="Cari transaksi atau pelanggan"
                                placeholder="Cari transaksi..."
                                class="h-10 w-full rounded-xl border border-[#e7eaee] bg-white pl-9 pr-3 text-sm text-[#34404c] outline-none placeholder:text-[#a6afb9] focus:border-[#63b89c] focus:ring-2 focus:ring-[#63b89c]/15 sm:w-52"
                            />
                        </label>
                        <button
                            aria-label="Notifikasi"
                            class="relative flex size-10 items-center justify-center rounded-xl border border-[#e7eaee] bg-white text-[#737f8b] transition hover:bg-[#f5f7f8]"
                        >
                            <Bell class="size-[18px]" />
                            <span class="absolute right-2 top-2 size-2 rounded-full border-2 border-white bg-[#ef8c63]" />
                        </button>
                        <button
                            class="flex h-10 items-center gap-2 rounded-xl border border-[#e7eaee] bg-white px-3 text-sm font-medium text-[#57636f] transition hover:bg-[#f5f7f8]"
                        >
                            <CalendarDays class="size-4 text-[#84909b]" />
                            Hari ini
                            <ChevronDown class="size-3.5 text-[#98a2ad]" />
                        </button>
                        <button
                            class="flex h-10 items-center gap-2 rounded-xl bg-[#31866f] px-4 text-sm font-semibold text-white shadow-sm transition hover:bg-[#28735e]"
                        >
                            <Plus class="size-4" />
                            Transaksi baru
                        </button>
                    </div>
                </section>

                <section aria-label="Ringkasan usaha" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <article
                        v-for="stat in stats"
                        :key="stat.label"
                        class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-[0_2px_8px_rgba(27,39,51,0.025)]"
                    >
                        <div class="flex items-start justify-between">
                            <div class="flex flex-col gap-3">
                                <span class="text-[13px] font-medium text-[#89939e]">{{ stat.label }}</span>
                                <strong class="text-[26px] font-semibold leading-none tracking-tight text-[#25313c]">{{ stat.value }}</strong>
                            </div>
                            <span
                                class="flex size-10 items-center justify-center rounded-xl"
                                :class="{
                                    'bg-[#eaf6f1] text-[#438e77]': stat.tone === 'mint',
                                    'bg-[#edf1ff] text-[#6178cf]': stat.tone === 'blue',
                                    'bg-[#fff5e8] text-[#d99a45]': stat.tone === 'amber',
                                    'bg-[#f4edff] text-[#956bc9]': stat.tone === 'violet',
                                }"
                            >
                                <component :is="stat.icon" class="size-[19px]" />
                            </span>
                        </div>
                        <div class="mt-4 flex items-center gap-1.5 text-xs">
                            <component
                                :is="stat.positive ? ArrowUpRight : ArrowDownRight"
                                class="size-3.5"
                                :class="stat.positive ? 'text-[#45a283]' : 'text-[#d99a45]'"
                            />
                            <span :class="stat.positive ? 'font-semibold text-[#45a283]' : 'font-medium text-[#bf8740]'">{{ stat.change }}</span>
                            <span class="text-[#a0a9b2]">dari kemarin</span>
                        </div>
                    </article>
                </section>

                <section class="grid gap-5 xl:grid-cols-[minmax(0,1.7fr)_minmax(310px,0.85fr)]">
                    <article class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-[0_2px_8px_rgba(27,39,51,0.025)] sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="flex flex-col gap-1">
                                <h2 class="text-base font-semibold text-[#27333e]">Performa pendapatan</h2>
                                <p class="text-xs text-[#98a2ad]">Perkembangan omzet selama 7 hari terakhir</p>
                            </div>
                            <button class="flex items-center gap-1.5 rounded-lg border border-[#e9edf0] px-3 py-2 text-xs font-medium text-[#6e7985]">
                                Minggu ini <ChevronDown class="size-3.5" />
                            </button>
                        </div>
                        <div class="mt-5 flex items-end gap-3">
                            <p class="text-[27px] font-semibold tracking-tight text-[#25313c]">Rp 14.820.000</p>
                            <span class="mb-1 flex items-center gap-0.5 rounded-md bg-[#eaf6f1] px-1.5 py-1 text-[10px] font-semibold text-[#438e77]">
                                <ArrowUpRight class="size-3" /> 8,4%
                            </span>
                        </div>
                        <div class="mt-4">
                            <svg
                                viewBox="0 0 405 150"
                                class="h-44 w-full overflow-visible"
                                role="img"
                                aria-label="Grafik pendapatan tujuh hari terakhir"
                            >
                                <defs>
                                    <linearGradient id="revenue-fill" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#65b99c" stop-opacity=".2" />
                                        <stop offset="100%" stop-color="#65b99c" stop-opacity="0" />
                                    </linearGradient>
                                </defs>
                                <line x1="0" y1="25" x2="405" y2="25" stroke="#edf0f2" stroke-dasharray="3 5" />
                                <line x1="0" y1="65" x2="405" y2="65" stroke="#edf0f2" stroke-dasharray="3 5" />
                                <line x1="0" y1="105" x2="405" y2="105" stroke="#edf0f2" stroke-dasharray="3 5" />
                                <polygon :points="`0,145 ${chartPoints} 405,145`" fill="url(#revenue-fill)" />
                                <polyline
                                    :points="chartPoints"
                                    fill="none"
                                    stroke="#4ba787"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="3"
                                />
                                <circle cx="315" cy="34" r="4.5" fill="#fff" stroke="#4ba787" stroke-width="2.5" />
                                <circle cx="405" cy="17" r="4.5" fill="#fff" stroke="#4ba787" stroke-width="2.5" />
                            </svg>
                            <div class="-mt-1 flex justify-between text-[10px] font-medium text-[#a2abb4]">
                                <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                            </div>
                        </div>
                    </article>

                    <article class="relative overflow-hidden rounded-2xl bg-[#286f5c] p-6 text-white shadow-[0_8px_24px_rgba(40,111,92,0.12)]">
                        <div class="absolute -right-10 -top-14 size-48 rounded-full border border-white/10" />
                        <div class="absolute -right-4 -top-8 size-32 rounded-full border border-white/10" />
                        <div class="relative flex h-full flex-col justify-between gap-8">
                            <div class="flex items-center justify-between">
                                <span
                                    class="flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-[11px] font-semibold tracking-wide text-[#d2eee3]"
                                >
                                    <Sparkles class="size-3.5" /> IDE PROMO
                                </span>
                                <button aria-label="Opsi promosi" class="rounded-lg p-1.5 text-white/70 hover:bg-white/10">
                                    <MoreHorizontal class="size-5" />
                                </button>
                            </div>
                            <div class="flex flex-col gap-2">
                                <h2 class="max-w-[260px] text-[22px] font-semibold leading-snug">Bikin pelanggan balik lagi.</h2>
                                <p class="max-w-[280px] text-sm leading-relaxed text-[#d2e8df]">
                                    Berikan diskon 15% untuk pelanggan yang sudah 5 kali mencuci bulan ini.
                                </p>
                            </div>
                            <div class="flex items-end justify-between gap-3">
                                <div class="flex flex-col gap-1">
                                    <span class="text-[10px] font-medium uppercase tracking-[.13em] text-[#afd4c5]">PROMO AKTIF</span>
                                    <strong class="text-sm font-semibold">Pelanggan Setia</strong>
                                </div>
                                <button
                                    class="flex items-center gap-2 rounded-lg bg-white px-3.5 py-2.5 text-xs font-semibold text-[#286f5c] transition hover:bg-[#eaf6f1]"
                                >
                                    Lihat promo <ArrowRight class="size-3.5" />
                                </button>
                            </div>
                        </div>
                    </article>
                </section>

                <section class="grid items-start gap-5 xl:grid-cols-[minmax(0,1.7fr)_minmax(310px,0.85fr)]">
                    <article
                        id="transaksi"
                        class="overflow-hidden rounded-2xl border border-[#edf0f2] bg-white shadow-[0_2px_8px_rgba(27,39,51,0.025)]"
                    >
                        <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-6">
                            <div class="flex flex-col gap-1">
                                <h2 class="text-base font-semibold text-[#27333e]">Pesanan terbaru</h2>
                                <p class="text-xs text-[#98a2ad]">Pantau proses cucian yang sedang berjalan</p>
                            </div>
                            <button class="flex items-center gap-1.5 text-xs font-semibold text-[#438e77] hover:text-[#286f5c]">
                                Semua pesanan <ArrowRight class="size-3.5" />
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[700px] text-left">
                                <thead>
                                    <tr
                                        class="border-y border-[#f0f2f4] bg-[#fafbfc] text-[10px] font-semibold uppercase tracking-[.08em] text-[#9ba5ae]"
                                    >
                                        <th class="px-6 py-3 font-semibold">Pelanggan</th>
                                        <th class="px-4 py-3 font-semibold">Layanan</th>
                                        <th class="px-4 py-3 font-semibold">Total</th>
                                        <th class="px-4 py-3 font-semibold">Status</th>
                                        <th class="px-4 py-3 font-semibold">Nota</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="order in orders" :key="order.code" class="border-b border-[#f1f3f5] last:border-0">
                                        <td class="px-6 py-3.5">
                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="flex size-9 shrink-0 items-center justify-center rounded-full text-[11px] font-semibold"
                                                    :class="order.color"
                                                    >{{ order.initials }}</span
                                                >
                                                <div class="flex flex-col gap-0.5">
                                                    <span class="text-xs font-semibold text-[#3b4651]">{{ order.customer }}</span>
                                                    <span class="text-[10px] text-[#a0a9b2]">{{ order.code }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs text-[#77828d]">{{ order.service }}</td>
                                        <td class="px-4 py-3.5 text-xs font-semibold text-[#45515d]">{{ order.total }}</td>
                                        <td class="px-4 py-3.5">
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-semibold"
                                                :class="{
                                                    'bg-[#edf2ff] text-[#6379c9]': order.tone === 'blue',
                                                    'bg-[#eaf6f1] text-[#438e77]': order.tone === 'green',
                                                    'bg-[#fff5e8] text-[#bf8740]': order.tone === 'amber',
                                                    'bg-[#f4edff] text-[#956bc9]': order.tone === 'violet',
                                                }"
                                            >
                                                <span class="size-1.5 rounded-full bg-current" />{{ order.status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs font-medium text-[#74808b]">{{ order.code.slice(-3) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="flex items-center justify-between border-t border-[#f0f2f4] px-6 py-3.5 text-[11px] text-[#98a2ad]">
                            <span>Menampilkan 4 dari 38 pesanan aktif</span>
                            <button class="font-semibold text-[#438e77]">Lihat semua</button>
                        </div>
                    </article>

                    <div class="flex flex-col gap-5">
                        <article class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-[0_2px_8px_rgba(27,39,51,0.025)] sm:p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex flex-col gap-1">
                                    <h2 class="text-base font-semibold text-[#27333e]">Status cucian</h2>
                                    <p class="text-xs text-[#98a2ad]">38 pesanan aktif saat ini</p>
                                </div>
                                <button aria-label="Menu status cucian" class="rounded-lg p-1 text-[#98a2ad] hover:bg-[#f5f7f8]">
                                    <MoreHorizontal class="size-5" />
                                </button>
                            </div>
                            <div class="mt-5 flex h-2.5 overflow-hidden rounded-full bg-[#f0f2f4]">
                                <span v-for="status in statusSummary" :key="status.label" :class="status.color" :style="{ width: status.percent }" />
                            </div>
                            <div class="mt-5 flex flex-col gap-3.5">
                                <div v-for="status in statusSummary" :key="status.label" class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <span class="size-2 rounded-full" :class="status.color" />
                                        <span class="text-xs text-[#6f7a85]">{{ status.label }}</span>
                                    </div>
                                    <span class="text-xs font-semibold text-[#3d4853]"
                                        >{{ status.count }} <span class="font-normal text-[#a0a9b2]">pesanan</span></span
                                    >
                                </div>
                            </div>
                        </article>

                        <article id="pickup" class="rounded-2xl border border-[#edf0f2] bg-white p-5 shadow-[0_2px_8px_rgba(27,39,51,0.025)] sm:p-6">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex flex-col gap-1">
                                    <h2 class="text-base font-semibold text-[#27333e]">Pickup hari ini</h2>
                                    <p class="text-xs text-[#98a2ad]">3 jadwal penjemputan berikutnya</p>
                                </div>
                                <button
                                    aria-label="Lihat semua pickup"
                                    class="flex size-8 items-center justify-center rounded-lg border border-[#edf0f2] text-[#84909b] hover:bg-[#f7f8fa]"
                                >
                                    <ArrowRight class="size-4" />
                                </button>
                            </div>
                            <div class="mt-4 flex flex-col divide-y divide-[#f1f3f5]">
                                <div v-for="pickup in pickups" :key="pickup.name" class="flex items-center gap-3 py-3 first:pt-1 last:pb-0">
                                    <span
                                        class="flex size-9 shrink-0 items-center justify-center rounded-full text-[11px] font-semibold"
                                        :class="pickup.color"
                                        >{{ pickup.initials }}</span
                                    >
                                    <div class="flex min-w-0 flex-1 flex-col gap-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="truncate text-xs font-semibold text-[#46515c]">{{ pickup.name }}</span>
                                            <span class="flex shrink-0 items-center gap-1 text-[10px] font-medium text-[#818c97]"
                                                ><Clock3 class="size-3" /> {{ pickup.time }}</span
                                            >
                                        </div>
                                        <span class="truncate text-[10px] text-[#9aa4ae]">{{ pickup.address }}</span>
                                        <span class="flex items-center gap-1 text-[10px] text-[#6b9f8c]"
                                            ><MapPin class="size-3" /> {{ pickup.distance }} dari cabang</span
                                        >
                                    </div>
                                </div>
                            </div>
                            <button
                                class="mt-4 flex w-full items-center justify-center gap-2 rounded-lg border border-[#dcece5] bg-[#f5faf7] py-2.5 text-xs font-semibold text-[#438e77] transition hover:bg-[#eaf6f1]"
                            >
                                <Check class="size-3.5" /> Kelola jadwal pickup
                            </button>
                        </article>
                    </div>
                </section>

                <footer class="flex flex-wrap items-center justify-between gap-2 pb-2 text-[10px] text-[#a4adb6]">
                    <span>Laundry Maul · Dashboard operasional</span>
                    <span>Data contoh untuk pratinjau desain</span>
                </footer>
            </div>
        </main>
    </AppLayout>
</template>
