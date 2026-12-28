<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Masuk | {{ config('app.name', 'Laundry Mager') }}</title>

        <!-- Fonts: Lato & JetBrains Mono sesuai design.md -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-[100dvh] bg-knoll-blush font-sans text-knoll-charcoal antialiased overflow-x-hidden">
        <div class="relative flex min-h-[100dvh] flex-col">
            {{-- Split latar pastel 50/50 sesuai karakter Knolling --}}
            <div class="pointer-events-none fixed inset-y-0 right-0 hidden w-1/2 bg-knoll-lavender/85 lg:block" aria-hidden="true"></div>

            {{-- Bar atas ringkas --}}
            <header class="relative z-[100] border-b border-knoll-charcoal/15 bg-knoll-paper/95">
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

            {{-- Konten utama --}}
            <main class="relative flex flex-1 items-center justify-center px-6 py-10 sm:py-14">
                @isset($aside)
                    <div class="grid w-full max-w-[960px] grid-cols-1 items-stretch gap-6 lg:grid-cols-12">
                        <div class="hidden lg:col-span-6 lg:flex">
                            {{ $aside }}
                        </div>
                        <div class="knoll-card flex flex-col justify-center p-6 shadow-lifted sm:p-8 lg:col-span-6">
                            {{ $slot }}
                        </div>
                    </div>
                @else
                    <div class="knoll-card w-full max-w-md p-6 shadow-lifted sm:p-8">
                        {{ $slot }}
                    </div>
                @endisset
            </main>

            <footer class="relative border-t border-knoll-charcoal/10 bg-knoll-paper/75 py-4 text-center text-xs text-knoll-ink">
                &copy; {{ now()->year }} Laundry Mager. Area akses internal pengelola outlet.
            </footer>
        </div>
    </body>
</html>
