<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lacak Status Cucian | Laundry Mager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-[100dvh] bg-knoll-blush-soft font-sans text-knoll-charcoal antialiased overflow-x-hidden">
    <div class="flex min-h-[100dvh] flex-col">
        <header class="sticky top-0 z-[100] border-b border-knoll-charcoal/15 bg-knoll-paper/95">
            <div class="mx-auto flex max-w-[1280px] items-center justify-between gap-4 px-6 py-3.5">
                <a href="{{ route('home') }}" class="inline-flex min-h-[44px] items-center gap-2.5 text-lg font-black tracking-tight text-knoll-charcoal">
                    <svg width="28" height="28" viewBox="0 0 28 28" aria-hidden="true" class="shrink-0">
                        <rect x="2" y="2" width="11" height="11" rx="3" fill="#F6D0D6" stroke="#2D2D2D" stroke-width="1.5" />
                        <rect x="15" y="2" width="11" height="11" rx="3" fill="#CBE4F0" stroke="#2D2D2D" stroke-width="1.5" />
                        <rect x="2" y="15" width="11" height="11" rx="3" fill="#D0F0C0" stroke="#2D2D2D" stroke-width="1.5" />
                        <rect x="15" y="15" width="11" height="11" rx="3" fill="#E6E6FA" stroke="#2D2D2D" stroke-width="1.5" />
                    </svg>
                    <span>Laundry Mager</span>
                </a>
                <a href="{{ route('home') }}" class="knoll-btn-secondary bg-white px-4 py-2 text-xs">
                    Kembali ke Beranda
                </a>
            </div>
        </header>

        <main class="mx-auto w-full max-w-3xl flex-1 px-6 py-10 sm:py-14">
            <div class="knoll-card p-6 sm:p-8">
                <h1 class="text-2xl font-black tracking-tight text-knoll-charcoal">Lacak Status Cucian</h1>
                <p class="mt-1 text-sm text-knoll-ink">
                    Masukkan nomor order (contoh: <span class="font-mono font-bold text-knoll-charcoal">LM-261228-ABCD</span>) dan nomor telepon/WhatsApp yang terdaftar.
                </p>

                <form method="GET" action="{{ route('orders.track') }}" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-12 sm:items-end">
                    <div class="sm:col-span-5">
                        <label for="order_code" class="knoll-label">Kode Order *</label>
                        <input id="order_code" name="order_code" type="text" required value="{{ $orderCode }}" placeholder="LM-XXXXXX-XXXX" class="knoll-input font-mono uppercase">
                    </div>

                    <div class="sm:col-span-5">
                        <label for="phone" class="knoll-label">No. WhatsApp / Telepon *</label>
                        <input id="phone" name="phone" type="tel" required value="{{ $phoneInput }}" placeholder="08xxxxxxxxxx" class="knoll-input font-mono">
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="knoll-btn-primary w-full">Lacak</button>
                    </div>
                </form>

                @if ($notFound)
                    <div class="mt-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-bold text-red-800" role="alert">
                        Pesanan dengan kode dan nomor tersebut tidak ditemukan. Periksa kembali penulisan kode order Anda.
                    </div>
                @endif

                @if ($order)
                    <div class="mt-8 space-y-5 border-t border-dashed border-knoll-charcoal/20 pt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-mono text-xs text-knoll-ink">{{ $order->branch?->name ?? 'Laundry Mager' }}</p>
                                <h2 class="font-mono text-xl font-bold text-knoll-charcoal">{{ $order->order_code }}</h2>
                            </div>
                            <span class="rounded-lg border px-3 py-1.5 text-xs font-bold {{ $order->statusBadgeClasses() }}">
                                {{ $order->statusLabel() }}
                            </span>
                        </div>

                        @php
                            $steps = [
                                ['key' => 'menunggu_kurir', 'label' => 'Pesanan Diterima Cabang', 'time' => $order->created_at],
                                ['key' => 'dijemput_kurir', 'label' => 'Kurir Menjemput', 'time' => $order->accepted_at],
                                ['key' => 'diproses', 'label' => 'Ukur Ulang & Proses Cuci', 'time' => $order->measured_at],
                                ['key' => 'selesai_cuci', 'label' => 'Cucian Selesai', 'time' => $order->laundry_ready_at],
                                ['key' => 'diantar_kurir', 'label' => 'Diantar Kurir', 'time' => $order->out_for_delivery_at],
                                ['key' => 'selesai', 'label' => 'Diterima Pelanggan', 'time' => $order->delivered_at],
                            ];
                            $orderFlow = array_column($steps, 'key');
                            $currentIdx = array_search($order->status, $orderFlow, true);
                        @endphp

                        <ol class="space-y-2.5">
                            @foreach ($steps as $idx => $step)
                                @php
                                    $done = $currentIdx !== false && $idx <= $currentIdx;
                                @endphp
                                <li class="flex items-center justify-between gap-3 rounded-xl border border-knoll-charcoal/15 {{ $done ? 'bg-knoll-mint-soft' : 'bg-white' }} px-4 py-3 text-sm">
                                    <span class="font-bold {{ $done ? 'text-knoll-charcoal' : 'text-knoll-ink' }}">
                                        {{ $idx + 1 }}. {{ $step['label'] }}
                                    </span>
                                    <span class="font-mono text-xs text-knoll-ink">
                                        {{ $step['time'] ? $step['time']->format('d/m H:i') : '-' }}
                                    </span>
                                </li>
                            @endforeach
                        </ol>

                        <dl class="grid grid-cols-1 gap-3 rounded-xl border border-knoll-charcoal/15 bg-knoll-lavender/35 p-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-bold text-knoll-ink">Kurir Penjemput / Pengantar</dt>
                                <dd class="font-bold text-knoll-charcoal">{{ $order->courier?->name ?? 'Menunggu kurir cabang' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-bold text-knoll-ink">{{ $order->measured_at ? 'Total Aktual' : 'Total Estimasi' }}</dt>
                                <dd class="font-mono font-bold text-knoll-charcoal">Rp {{ number_format($order->finalAmount(), 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>
