<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laundry Mager') }} | Panel Admin</title>

        <!-- Fonts: Lato & JetBrains Mono sesuai design.md -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Lato:wght@400;700;900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-[100dvh] bg-knoll-blush-soft font-sans text-knoll-charcoal antialiased overflow-x-hidden">
        <div class="flex min-h-[100dvh] flex-col">
            @include('layouts.navigation')

            <!-- Header Halaman -->
            @isset($header)
                <header class="border-b border-knoll-charcoal/15 bg-knoll-paper/80">
                    <div class="mx-auto max-w-[1280px] px-6 py-5">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Konten Utama -->
            <main class="flex-1">
                {{ $slot }}
            </main>

            <footer class="border-t border-knoll-charcoal/15 bg-knoll-paper/85">
                <div class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-3 px-6 py-4 text-xs text-knoll-ink">
                    <span>&copy; {{ now()->year }} Laundry Mager. Panel Pengelola Outlet.</span>
                    <a href="{{ route('home') }}" class="font-bold text-knoll-charcoal underline decoration-knoll-charcoal/40 underline-offset-4 hover:decoration-knoll-charcoal">
                        Buka Landing Page
                    </a>
                </div>
            </footer>
        </div>
    </body>
</html>
