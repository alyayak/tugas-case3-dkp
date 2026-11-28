<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Dashboard' }} - {{ config('app.name', 'InventarisKu') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
</head>
<body class="min-h-screen bg-white dark:bg-zinc-900 text-zinc-900 dark:text-zinc-100 antialiased">
    <flux:sidebar sticky collapsible="mobile" class="bg-zinc-50 dark:bg-zinc-950 border-r border-zinc-200 dark:border-zinc-800">
        <flux:sidebar.header>
            <flux:sidebar.brand
                href="{{ route('dashboard') }}"
                name="InventarisKu"
                wire:navigate
            >
                <x-slot name="logo">
                    <div class="flex size-6 items-center justify-center rounded-md bg-zinc-900 text-white dark:bg-white dark:text-zinc-900">
                        <flux:icon.cube class="size-4" />
                    </div>
                </x-slot>
            </flux:sidebar.brand>

            <flux:sidebar.collapse class="lg:hidden" />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group heading="Menu Utama">
                <flux:sidebar.item
                    icon="home"
                    href="{{ route('dashboard') }}"
                    :current="request()->routeIs('dashboard')"
                    wire:navigate
                >
                    Dashboard (Cache)
                </flux:sidebar.item>

                <flux:sidebar.item
                    icon="archive-box"
                    href="{{ route('items.index') }}"
                    :current="request()->routeIs('items.*')"
                    wire:navigate
                >
                    Data Inventaris
                </flux:sidebar.item>
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:sidebar.spacer />

        {{-- Theme Toggle (Alpine.js + Flux) --}}
        <div
            x-data="{ dark: document.documentElement.classList.contains('dark') }"
            class="px-2 pb-1"
        >
            <flux:button
                variant="subtle"
                size="sm"
                class="w-full justify-start"
                x-on:click="dark = !dark; window.Flux.applyAppearance(dark ? 'dark' : 'light')"
            >
                <flux:icon.moon x-show="!dark" class="size-4" />
                <flux:icon.sun x-show="dark" x-cloak class="size-4" />
                <span x-text="dark ? 'Mode Terang' : 'Mode Gelap'"></span>
            </flux:button>
        </div>

        {{-- User Profile & Logout --}}
        <flux:dropdown position="top" align="start" class="max-lg:hidden">
            <flux:sidebar.profile name="{{ auth()->user()->name }}" />

            <flux:menu>
                <div class="px-2 py-1.5 text-xs text-zinc-500 dark:text-zinc-400">
                    {{ auth()->user()->email }}
                </div>
                <flux:menu.separator />
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item type="submit" icon="arrow-right-start-on-rectangle">
                        Keluar
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    {{-- Mobile Header --}}
    <flux:header class="lg:hidden border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <div class="ms-2 flex items-center gap-2 font-semibold text-sm">
            <span class="inline-flex size-6 items-center justify-center rounded-md bg-zinc-900 text-white dark:bg-white dark:text-zinc-900">
                <flux:icon.cube class="size-3.5" />
            </span>
            <span>InventarisKu</span>
        </div>

        <flux:spacer />

        <flux:dropdown position="bottom" align="end">
            <flux:profile name="{{ auth()->user()->name }}" />

            <flux:menu>
                <div class="px-2 py-1.5 text-xs text-zinc-500 dark:text-zinc-400">
                    {{ auth()->user()->email }}
                </div>
                <flux:menu.separator />
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <flux:menu.item type="submit" icon="arrow-right-start-on-rectangle">
                        Keluar
                    </flux:menu.item>
                </form>
            </flux:menu>
        </flux:dropdown>
    </flux:header>

    <flux:main>
        {{-- Session Status Banner (Alpine.js) --}}
        @if (session('status'))
            <div
                x-data="{ show: true }"
                x-init="setTimeout(() => show = false, 5000)"
                x-show="show"
                x-transition
                class="mb-6"
            >
                <flux:callout variant="success" icon="check-circle">
                    <flux:callout.text>{{ session('status') }}</flux:callout.text>
                </flux:callout>
            </div>
        @endif

        {{ $slot }}
    </flux:main>

    <flux:toast />

    @fluxScripts
</body>
</html>
