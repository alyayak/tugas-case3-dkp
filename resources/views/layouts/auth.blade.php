<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Autentikasi' }} - {{ config('app.name', 'InventarisKu') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:px-6">
        {{-- Appearance Switcher (Alpine.js + Flux) --}}
        <div class="w-full max-w-md flex items-center justify-between mb-6">
            <a href="{{ route('login') }}" class="flex items-center gap-2.5 font-semibold text-lg tracking-tight">
                <span class="inline-flex size-9 items-center justify-center rounded-xl bg-zinc-900 text-white dark:bg-white dark:text-zinc-900 shadow-xs">
                    <flux:icon.cube class="size-5" />
                </span>
                <span>InventarisKu</span>
            </a>

            <div x-data="{ dark: document.documentElement.classList.contains('dark') }">
                <flux:button
                    variant="subtle"
                    size="sm"
                    icon="moon"
                    x-show="!dark"
                    x-on:click="window.Flux.applyAppearance('dark'); dark = true"
                    aria-label="Aktifkan mode gelap"
                >
                    Gelap
                </flux:button>
                <flux:button
                    variant="subtle"
                    size="sm"
                    icon="sun"
                    x-show="dark"
                    x-cloak
                    x-on:click="window.Flux.applyAppearance('light'); dark = false"
                    aria-label="Aktifkan mode terang"
                >
                    Terang
                </flux:button>
            </div>
        </div>

        {{-- Flash Status Alert (Alpine.js auto-dismissible) --}}
        @if (session('status'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 5000)"
                x-show="show"
                x-transition
                class="w-full max-w-md mb-4"
            >
                <flux:callout variant="success" icon="check-circle">
                    <flux:callout.text>{{ session('status') }}</flux:callout.text>
                </flux:callout>
            </div>
        @endif

        <div class="w-full max-w-md">
            @yield('content')
        </div>

        <p class="mt-8 text-xs text-center text-zinc-500 dark:text-zinc-400">
            Tugas Case 3 &bull; Laravel + Livewire + Flux + Tailwind CSS + Alpine.js
        </p>
    </div>

    @fluxScripts
</body>
</html>
