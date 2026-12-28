@props([
    'pricePerKg' => 8000,
    'pricePerCm2' => 2,
])

<div class="relative mx-auto w-full max-w-[540px] rounded-xl border border-knoll-charcoal/15 bg-knoll-paper p-5 shadow-lifted sm:p-7">
    <div class="mb-4 flex items-center justify-between border-b border-dashed border-knoll-charcoal/20 pb-3">
        <span class="font-mono text-xs font-medium text-knoll-ink">TATA LETAK LAYANAN</span>
        <span class="font-mono text-xs font-medium text-knoll-ink">SKALA 1:10</span>
    </div>

    <svg
        viewBox="0 0 480 390"
        width="480"
        height="390"
        class="h-auto w-full select-none"
        role="img"
        aria-label="Ilustrasi flat lay peralatan Laundry Mager tersusun rapi: baju terlipat, karpet gulung, meteran cm, dan tag harga"
    >
        <defs>
            <filter id="knollShadow" x="-12%" y="-12%" width="130%" height="130%">
                <feDropShadow dx="5" dy="7" stdDeviation="5" flood-color="#2D2D2D" flood-opacity="0.14" />
            </filter>
        </defs>

        {{-- Latar meja pastel split 50/50 --}}
        <rect x="0" y="0" width="240" height="390" rx="10" fill="#FAE5E8" />
        <rect x="240" y="0" width="240" height="390" rx="10" fill="#E6E6FA" />
        <line x1="240" y1="0" x2="240" y2="390" stroke="#2D2D2D" stroke-opacity="0.12" stroke-width="1" stroke-dasharray="4 4" />

        {{-- Baju terlipat rapi (kiri atas) --}}
        <g filter="url(#knollShadow)">
            <rect x="26" y="28" width="188" height="148" rx="10" fill="#CBE4F0" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
            <rect x="46" y="42" width="148" height="120" rx="4" fill="#DFF0F8" stroke="#2D2D2D" stroke-opacity="0.14" stroke-width="1" />
            {{-- Kerah baju --}}
            <path d="M90 28 L120 56 L150 28" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.35" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M98 28 L120 48 L142 28" fill="#B4D6E7" stroke="#2D2D2D" stroke-opacity="0.25" stroke-width="1" />
            {{-- Garis lipatan & kancing --}}
            <line x1="120" y1="56" x2="120" y2="176" stroke="#2D2D2D" stroke-opacity="0.18" stroke-width="1" stroke-dasharray="3 3" />
            <circle cx="120" cy="78" r="2.5" fill="#2D2D2D" fill-opacity="0.45" />
            <circle cx="120" cy="108" r="2.5" fill="#2D2D2D" fill-opacity="0.45" />
            <circle cx="120" cy="138" r="2.5" fill="#2D2D2D" fill-opacity="0.45" />
            {{-- Saku dada --}}
            <rect x="142" y="76" width="32" height="30" rx="2" fill="#CBE4F0" stroke="#2D2D2D" stroke-opacity="0.28" stroke-width="1" />
        </g>
        <text x="26" y="198" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="11" font-weight="600">01. CUCI BAJU (KG)</text>

        {{-- Karpet gulung & grid cm2 (kanan atas) --}}
        <g filter="url(#knollShadow)">
            <rect x="266" y="28" width="188" height="106" rx="10" fill="#D0F0C0" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
            {{-- Motif geometris karpet 90 derajat --}}
            <rect x="284" y="44" width="152" height="74" rx="2" fill="#E5F7DC" stroke="#2D2D2D" stroke-opacity="0.25" stroke-width="1" />
            <line x1="334" y1="44" x2="334" y2="118" stroke="#2D2D2D" stroke-opacity="0.2" stroke-width="1" />
            <line x1="386" y1="44" x2="386" y2="118" stroke="#2D2D2D" stroke-opacity="0.2" stroke-width="1" />
            <line x1="284" y1="81" x2="436" y2="81" stroke="#2D2D2D" stroke-opacity="0.2" stroke-width="1" />
            {{-- Rumbai karpet kanan & kiri --}}
            <path d="M276 48 h8 M276 58 h8 M276 68 h8 M276 78 h8 M276 88 h8 M276 98 h8 M276 108 h8" stroke="#2D2D2D" stroke-opacity="0.35" stroke-width="1.5" />
            <path d="M436 48 h8 M436 58 h8 M436 68 h8 M436 78 h8 M436 88 h8 M436 98 h8 M436 108 h8" stroke="#2D2D2D" stroke-opacity="0.35" stroke-width="1.5" />
            <rect x="338" y="69" width="44" height="24" rx="4" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.25" stroke-width="1" />
            <text x="360" y="85" text-anchor="middle" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="10" font-weight="600">cm2</text>
        </g>

        {{-- Penggaris cm tepat di bawah karpet --}}
        <g filter="url(#knollShadow)">
            <rect x="266" y="146" width="188" height="30" rx="5" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.3" stroke-width="1.5" />
            <path d="M282 146 v11 M294 146 v6 M306 146 v11 M318 146 v6 M330 146 v11 M342 146 v6 M354 146 v11 M366 146 v6 M378 146 v11 M390 146 v6 M402 146 v11 M414 146 v6 M426 146 v11 M438 146 v6" stroke="#2D2D2D" stroke-opacity="0.55" stroke-width="1.2" />
            <text x="282" y="170" fill="#474747" font-family="JetBrains Mono, monospace" font-size="9">0</text>
            <text x="350" y="170" fill="#474747" font-family="JetBrains Mono, monospace" font-size="9">100</text>
            <text x="418" y="170" fill="#474747" font-family="JetBrains Mono, monospace" font-size="9">200</text>
        </g>
        <text x="266" y="198" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="11" font-weight="600">02. CUCI KARPET (CM2)</text>

        {{-- Sabun batang / deterjen + gantungan kayu (kiri bawah) --}}
        <g filter="url(#knollShadow)">
            <rect x="26" y="224" width="90" height="122" rx="10" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
            <rect x="38" y="238" width="66" height="58" rx="6" fill="#F6D0D6" stroke="#2D2D2D" stroke-opacity="0.16" stroke-width="1" />
            <line x1="46" y1="312" x2="96" y2="312" stroke="#2D2D2D" stroke-opacity="0.45" stroke-width="2" />
            <line x1="46" y1="324" x2="80" y2="324" stroke="#2D2D2D" stroke-opacity="0.25" stroke-width="2" />
            <text x="71" y="271" text-anchor="middle" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="10" font-weight="700">SOAP</text>
        </g>

        <g filter="url(#knollShadow)">
            <rect x="132" y="224" width="82" height="122" rx="10" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.22" stroke-width="1.5" />
            {{-- Pin peta sederhana --}}
            <path d="M173 250 c-16 0 -26 12 -26 26 c0 19 26 44 26 44 s26 -25 26 -44 c0 -14 -10 -26 -26 -26 z" fill="#CBE4F0" stroke="#2D2D2D" stroke-opacity="0.55" stroke-width="1.8" stroke-linejoin="round" />
            <circle cx="173" cy="276" r="8" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.55" stroke-width="1.5" />
            <text x="173" y="335" text-anchor="middle" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="9" font-weight="600">JEMPUT</text>
        </g>

        {{-- Kartu label tarif (kanan bawah) --}}
        <g filter="url(#knollShadow)">
            <rect x="266" y="224" width="188" height="122" rx="10" fill="#FDFCFE" stroke="#2D2D2D" stroke-opacity="0.25" stroke-width="1.5" />
            <circle cx="288" cy="244" r="6" fill="#F6D0D6" stroke="#2D2D2D" stroke-opacity="0.35" stroke-width="1.5" />
            <line x1="280" y1="264" x2="438" y2="264" stroke="#2D2D2D" stroke-opacity="0.14" stroke-width="1" stroke-dasharray="3 3" />
            <text x="282" y="286" fill="#474747" font-family="Lato, sans-serif" font-size="11" font-weight="700">TARIF BAJU / KG</text>
            <text x="438" y="286" text-anchor="end" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="12" font-weight="700">Rp {{ number_format($pricePerKg, 0, ',', '.') }}</text>
            <line x1="280" y1="300" x2="438" y2="300" stroke="#2D2D2D" stroke-opacity="0.12" stroke-width="1" />
            <text x="282" y="324" fill="#474747" font-family="Lato, sans-serif" font-size="11" font-weight="700">TARIF KARPET / CM2</text>
            <text x="438" y="324" text-anchor="end" fill="#2D2D2D" font-family="JetBrains Mono, monospace" font-size="12" font-weight="700">Rp {{ rtrim(rtrim(number_format($pricePerCm2, 4, ',', '.'), '0'), ',') }}</text>
        </g>

        <text x="26" y="370" fill="#474747" font-family="JetBrains Mono, monospace" font-size="10">03. ANTAR JEMPUT RUMAH</text>
        <text x="266" y="370" fill="#474747" font-family="JetBrains Mono, monospace" font-size="10">04. TARIF DARI ADMIN</text>
    </svg>
</div>
