<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $order->order_code }} | Laundry Mager</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media print {
            @page {
                size: 58mm auto;
                margin: 2mm;
            }
            body {
                background: #FFFFFF !important;
                color: #2D2D2D !important;
            }
            .no-print {
                display: none !important;
            }
            .thermal-paper {
                width: 100% !important;
                max-width: 58mm !important;
                margin: 0 !important;
                padding: 4px !important;
                border: none !important;
                box-shadow: none !important;
                font-size: 11px !important;
            }
        }
    </style>
</head>
<body class="min-h-[100dvh] bg-knoll-blush-soft px-4 py-8 font-sans text-knoll-charcoal antialiased">
    <div class="mx-auto max-w-md space-y-4">
        <div class="no-print flex flex-wrap items-center justify-between gap-2">
            <a href="{{ url()->previous() }}" class="knoll-btn-secondary bg-white px-4 py-2 text-xs">
                Kembali
            </a>
            <div class="flex flex-wrap gap-2">
                <button type="button" onclick="window.print()" class="knoll-btn-primary px-4 py-2 text-xs">
                    Cetak Thermal
                </button>
                @if ($order->customerWhatsappNumber() !== '')
                    <a
                        href="https://wa.me/{{ $order->customerWhatsappNumber() }}?text={{ rawurlencode($whatsappText) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="knoll-btn-secondary bg-knoll-mint px-4 py-2 text-xs"
                    >
                        Kirim WhatsApp
                    </a>
                @endif
            </div>
        </div>

        <article class="thermal-paper mx-auto w-full max-w-[320px] rounded-xl border border-knoll-charcoal/20 bg-white p-5 font-mono text-xs text-knoll-charcoal shadow-lifted">
            <div class="border-b border-dashed border-knoll-charcoal/40 pb-3 text-center">
                <p class="text-base font-bold uppercase">{{ $order->branch?->name ?? 'Laundry Mager' }}</p>
                @if ($order->branch?->address)
                    <p class="mt-0.5 text-[11px] leading-snug text-knoll-ink">{{ $order->branch->address }}</p>
                @endif
                @if ($order->branch?->phone)
                    <p class="text-[11px] text-knoll-ink">Telp: {{ $order->branch->phone }}</p>
                @endif
            </div>

            <dl class="mt-3 space-y-1 border-b border-dashed border-knoll-charcoal/40 pb-3">
                <div class="flex justify-between gap-2">
                    <dt>No. Order</dt>
                    <dd class="font-bold">{{ $order->order_code }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>Tanggal</dt>
                    <dd>{{ ($order->measured_at ?? $order->created_at)->format('d/m/Y H:i') }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>Pelanggan</dt>
                    <dd class="text-right font-bold">{{ $order->customer_name }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>Kurir</dt>
                    <dd class="text-right">{{ $order->courier?->name ?? '-' }}</dd>
                </div>
                <div class="flex justify-between gap-2">
                    <dt>Status</dt>
                    <dd class="text-right font-bold">{{ $order->statusLabel() }}</dd>
                </div>
            </dl>

            <div class="mt-3 space-y-2 border-b border-dashed border-knoll-charcoal/40 pb-3">
                <p class="font-bold uppercase">Rincian Cucian ({{ $order->serviceLabel() }})</p>

                @if ($order->actual_weight_kg > 0)
                    <div class="flex justify-between gap-2">
                        <span>Baju {{ number_format($order->actual_weight_kg, 2, ',', '.') }} kg x Rp {{ number_format($order->price_per_kg, 0, ',', '.') }}</span>
                        <span class="font-bold whitespace-nowrap">Rp {{ number_format($order->actual_weight_kg * $order->price_per_kg, 0, ',', '.') }}</span>
                    </div>
                @elseif ($order->estimated_weight_kg > 0 && $order->measured_at === null)
                    <div class="flex justify-between gap-2">
                        <span>Est. baju {{ number_format($order->estimated_weight_kg, 2, ',', '.') }} kg</span>
                        <span class="whitespace-nowrap">Rp {{ number_format($order->estimated_weight_kg * $order->price_per_kg, 0, ',', '.') }}</span>
                    </div>
                @endif

                @if ($order->actual_area_cm2 > 0)
                    <div class="flex justify-between gap-2">
                        <span>Karpet {{ rtrim(rtrim(number_format($order->actual_carpet_length_cm, 1, ',', '.'), '0'), ',') }}x{{ rtrim(rtrim(number_format($order->actual_carpet_width_cm, 1, ',', '.'), '0'), ',') }} cm ({{ number_format($order->actual_area_cm2, 0, ',', '.') }} cm2)</span>
                        <span class="font-bold whitespace-nowrap">Rp {{ number_format($order->actual_area_cm2 * $order->price_per_cm2, 0, ',', '.') }}</span>
                    </div>
                @elseif ($order->estimated_area_cm2 > 0 && $order->measured_at === null)
                    <div class="flex justify-between gap-2">
                        <span>Est. karpet {{ number_format($order->estimated_area_cm2, 0, ',', '.') }} cm2</span>
                        <span class="whitespace-nowrap">Rp {{ number_format($order->estimated_area_cm2 * $order->price_per_cm2, 0, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex justify-between gap-2">
                    <span>Ongkir jemput-antar ({{ number_format($order->distance_km, 1, ',', '.') }} km)</span>
                    <span class="whitespace-nowrap">Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}</span>
                </div>

                @if ($order->discount_amount > 0)
                    <div class="flex justify-between gap-2">
                        <span>Diskon {{ $order->promo_code ? '('.$order->promo_code.')' : '' }}</span>
                        <span class="whitespace-nowrap">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
            </div>

            <div class="mt-3 flex items-baseline justify-between gap-2 text-sm font-bold">
                <span>TOTAL</span>
                <span>Rp {{ number_format($order->finalAmount(), 0, ',', '.') }}</span>
            </div>

            @if ($order->measurement_notes)
                <p class="mt-2 border-t border-dashed border-knoll-charcoal/30 pt-2 text-[11px]">
                    Catatan: {{ $order->measurement_notes }}
                </p>
            @endif

            @if ($order->received_by_name)
                <p class="mt-2 text-[11px]">Diterima oleh: <strong>{{ $order->received_by_name }}</strong></p>
            @endif

            <p class="mt-4 border-t border-dashed border-knoll-charcoal/30 pt-3 text-center text-[10px] text-knoll-ink">
                Terima kasih telah memakai Laundry Mager.<br>
                Simpan nota ini sebagai bukti pengambilan.
            </p>
        </article>
    </div>
</body>
</html>
