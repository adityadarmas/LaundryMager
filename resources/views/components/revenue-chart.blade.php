@props([
    'chart',
    'title' => 'Rekap Grafik Perolehan',
    'subtitle' => 'Total pendapatan pesanan selesai 7 hari terakhir.',
    'showBranches' => false,
])

<div class="knoll-card p-6">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-dashed border-knoll-charcoal/20 pb-4">
        <div>
            <p class="text-xs font-bold text-knoll-ink">Rekap pendapatan</p>
            <h2 class="mt-0.5 text-lg font-black text-knoll-charcoal">{{ $title }}</h2>
            <p class="mt-0.5 text-xs text-knoll-ink">{{ $subtitle }}</p>
        </div>
        <div class="text-left sm:text-right">
            <p class="text-xs font-bold text-knoll-ink">Total Perolehan Selesai</p>
            <p class="font-mono text-2xl font-bold text-knoll-charcoal">
                Rp {{ number_format($chart['total_revenue'] ?? 0, 0, ',', '.') }}
            </p>
            <p class="font-mono text-xs text-knoll-ink">
                {{ $chart['completed_orders'] ?? 0 }} pesanan selesai
            </p>
        </div>
    </div>

    @if (($chart['completed_orders'] ?? 0) === 0)
        <div class="mt-5 rounded-xl border border-dashed border-knoll-charcoal/25 bg-knoll-lavender/35 p-8 text-center">
            <p class="text-sm font-bold text-knoll-charcoal">Belum ada pesanan selesai untuk ditampilkan pada grafik</p>
            <p class="mt-1 text-xs text-knoll-ink">
                Perolehan otomatis terhitung begitu kurir menyelesaikan pengantaran dan pelanggan menerima cucian.
            </p>
        </div>
    @else
        {{-- Grafik batang harian (CSS murni, pastel Knolling) --}}
        <div class="mt-6">
            <div class="grid h-48 grid-cols-7 items-end gap-2 sm:gap-4" role="img" aria-label="Grafik batang pendapatan 7 hari terakhir">
                @foreach ($chart['daily'] as $day)
                    <div class="flex h-full flex-col items-center justify-end gap-2">
                        <span class="font-mono text-[10px] font-bold text-knoll-ink">
                            {{ $day['amount'] > 0 ? number_format($day['amount'] / 1000, 0, ',', '.').'rb' : '0' }}
                        </span>
                        <div class="flex h-32 w-full items-end rounded-lg border border-knoll-charcoal/10 bg-knoll-blush-soft/45 p-1">
                            <div
                                class="w-full rounded-md border-[1.5px] {{ $day['amount'] > 0 ? 'border-knoll-charcoal/60 bg-knoll-blue' : 'border-transparent bg-transparent' }} transition-all duration-300"
                                style="height: {{ $day['height_pct'] }}%"
                                title="{{ $day['label'] }}: Rp {{ number_format($day['amount'], 0, ',', '.') }} ({{ $day['orders'] }} order)"
                            ></div>
                        </div>
                        <span class="font-mono text-[11px] font-medium text-knoll-charcoal whitespace-nowrap">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        @if ($showBranches && !empty($chart['branches']))
            <div class="mt-6 border-t border-dashed border-knoll-charcoal/20 pt-5">
                <h3 class="text-sm font-black text-knoll-charcoal">Perolehan per Cabang</h3>
                <ul class="mt-3 space-y-3">
                    @foreach ($chart['branches'] as $branch)
                        <li>
                            <div class="mb-1 flex items-center justify-between gap-2 text-xs">
                                <span class="font-bold text-knoll-charcoal">{{ $branch['name'] }}</span>
                                <span class="font-mono font-bold text-knoll-charcoal">
                                    Rp {{ number_format($branch['amount'], 0, ',', '.') }}
                                    <span class="font-normal text-knoll-ink">({{ $branch['orders'] }})</span>
                                </span>
                            </div>
                            <div class="h-3 w-full overflow-hidden rounded-lg border border-knoll-charcoal/20 bg-knoll-lavender/35">
                                <div class="h-full rounded-md border-r border-knoll-charcoal/40 bg-knoll-mint" style="width: {{ $branch['width_pct'] }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif
</div>
