<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="theme-color" content="#060d1c" />

        @php
            // Judul halaman bisa datang dari section Blade (view biasa) atau dari
            // parameter layout Livewire (mis. ->layout('layouts.app', ['title' => ...])).
            $layoutTitle = trim((string) ($title ?? $__env->yieldContent('title')));
            $layoutPageTitle = trim((string) ($pageTitle ?? $__env->yieldContent('page-title')));
            $layoutPageSubtitle = trim((string) ($pageSubtitle ?? $__env->yieldContent('page-subtitle')));
        @endphp

        <title>{{ $layoutTitle ?: __('app.app.name') }} — {{ __('app.app.company') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('surtec-mark.svg') }}" />

        <script>
            // Terapkan tema sebelum render agar tidak berkedip (FOUC).
            (function () {
                var t = localStorage.getItem('theme') || 'dark';
                document.documentElement.classList.toggle('dark', t === 'dark');
            })();
        </script>

        <script>
            window.__APP__ = {
                locale: '{{ app()->getLocale() }}',
                csrf: '{{ csrf_token() }}',
                labels: {
                    ngTitle: @json(__('notifikasi.new_ng')),
                    markRead: @json(__('notifikasi.mark_read')),
                },
            };
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>

    <body class="bg-electro h-full antialiased">
        <div class="flex min-h-full" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
            {{-- ══════════ SIDEBAR ══════════ --}}
            <aside
                class="fixed inset-y-0 left-0 z-50 w-[17rem] shrink-0 -translate-x-full border-r border-[var(--border-soft)] bg-[rgb(var(--surface-raised)_/_0.92)] backdrop-blur-2xl transition-transform duration-300 lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:flex-none"
                :class="sidebarOpen ? 'translate-x-0 shadow-2xl' : '-translate-x-full'"
            >
                <div class="flex h-full flex-col overflow-y-auto px-4 pb-4 pt-5">
                    {{-- Brand --}}
                    <a href="{{ route('dashboard') }}" class="mb-6 flex items-center gap-3 px-2">
                        <x-brand-mark class="h-10" />
                        <span class="min-w-0">
                            <span class="block truncate text-sm font-bold tracking-tight">{{ __('app.app.name') }}</span>
                        </span>
                    </a>

                    <nav class="flex-1 space-y-1" @click="sidebarOpen = false">
                        @php
                            $navItems = [
                                ['route' => 'dashboard', 'icon' => 'dashboard', 'label' => 'nav.dashboard', 'admin' => false],
                                ['route' => 'barang-masuk.index', 'icon' => 'masuk', 'label' => 'nav.masuk', 'admin' => false],
                                ['route' => 'barang-keluar.index', 'icon' => 'keluar', 'label' => 'nav.keluar', 'admin' => false],
                                ['route' => 'material.index', 'icon' => 'material', 'label' => 'nav.material', 'admin' => false],
                                ['route' => 'panacipta.index', 'icon' => 'panacipta', 'label' => 'nav.panacipta', 'admin' => false],
                                ['route' => 'laporan-mingguan.index', 'icon' => 'laporan', 'label' => 'nav.laporan', 'admin' => false],
                            ];
                        @endphp

                        @foreach ($navItems as $item)
                            @php $active = request()->routeIs($item['route']); @endphp
                            <a href="{{ route($item['route']) }}" class="nav-item {{ $active ? 'nav-item-active' : '' }}">
                                <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                                <span class="truncate">{{ __($item['label']) }}</span>
                                @if ($active)
                                    <span class="ml-auto h-1.5 w-1.5 rounded-full bg-neon-400"></span>
                                @endif
                            </a>
                        @endforeach

                        <a href="{{ route('notifikasi.index') }}" class="nav-item {{ request()->routeIs('notifikasi.index') ? 'nav-item-active' : '' }}">
                            <x-icon name="bell" class="h-5 w-5 shrink-0" />
                            <span class="truncate">{{ __('nav.notifikasi') }}</span>
                            @if (auth()->user()->unreadNotificationsCount() > 0)
                                <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-danger-500 px-1.5 text-[10px] font-bold text-white">
                                    {{ auth()->user()->unreadNotificationsCount() }}
                                </span>
                            @endif
                        </a>
                    </nav>

                    {{-- Bilingual info card --}}
                    <div class="mt-5 overflow-hidden rounded-2xl border border-[var(--border-soft)] bg-gradient-to-br from-brand-500/10 to-neon-500/10 p-3">
                        <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-brand-400">
                            <span class="relative flex h-2 w-2">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-success-500 opacity-75"></span>
                                <span class="relative inline-flex h-2 w-2 rounded-full bg-success-500"></span>
                            </span>
                            Live System
                        </div>
                        <p class="mt-1.5 text-[11px] leading-relaxed text-[rgb(var(--text-muted))]">
                            {{ __('dashboard.subtitle', ['app' => '']) ?? '' }}
                            Monitoring material real-time.
                        </p>
                    </div>

                    {{-- User --}}
                    <div class="mt-4 border-t border-[var(--border-soft)] pt-4">
                        <a href="{{ route('profile') }}" class="flex items-center gap-3 rounded-2xl px-2 py-2 transition hover:bg-brand-500/10">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-abyss-500 to-brand-700 text-xs font-bold text-white">
                                {{ auth()->user()->initials() }}
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-semibold">{{ auth()->user()->name }}</span>
                                <span class="block truncate text-[11px] text-[rgb(var(--text-muted))]">{{ __('role.' . (auth()->user()->role ?: 'user')) }}</span>
                            </span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="mt-1">
                            @csrf
                            <button type="submit" class="nav-item w-full text-danger-500 hover:bg-danger-500/10 hover:text-danger-500">
                                <x-icon name="logout" class="h-5 w-5 shrink-0" />
                                <span>{{ __('nav.logout') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            {{-- Overlay mobile --}}
            <div
                x-show="sidebarOpen"
                x-cloak
                x-transition.opacity.duration.200ms
                @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-slate-950/70 backdrop-blur-sm lg:hidden"
            ></div>

            {{-- ══════════ MAIN ══════════ --}}
            <div class="flex min-w-0 flex-1 flex-col">
                {{-- Topbar --}}
                <header class="sticky top-0 z-30 border-b border-[var(--border-soft)] bg-[rgb(var(--surface)_/_0.78)] backdrop-blur-xl">
                    <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                        <button @click="sidebarOpen = true" class="btn btn-ghost !h-10 !w-10 !p-0 lg:hidden" aria-label="Menu">
                            <x-icon name="menu" class="h-5 w-5" />
                        </button>

                        <div class="min-w-0 flex-1">
                            <h1 class="truncate text-base font-bold sm:text-lg">{{ $layoutPageTitle ?: __('app.app.name') }}</h1>
                            @if ($layoutPageSubtitle !== '')
                                <p class="truncate text-xs text-[rgb(var(--text-muted))]">{{ $layoutPageSubtitle }}</p>
                            @endif
                        </div>

                        {{-- Jam --}}
                        <div x-data class="hidden items-center gap-2 rounded-xl border border-[var(--border-soft)] bg-[rgb(var(--surface-raised))] px-3 py-2 md:flex">
                            <x-icon name="clock" class="h-4 w-4 text-brand-400" />
                            <span x-text="$store.clock.now" class="text-xs font-medium tabular-nums text-[rgb(var(--text-muted))]"></span>
                        </div>

                        {{-- Bahasa --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false" class="btn btn-ghost !h-10 !gap-1.5 !px-2.5">
                                <x-icon name="globe" class="h-4 w-4" />
                                <span class="text-xs font-bold uppercase">{{ app()->getLocale() }}</span>
                                <svg class="h-3 w-3 opacity-60" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 011.06 0L10 11.94l3.72-3.72a.75.75 0 111.06 1.06l-4.25 4.25a.75.75 0 01-1.06 0L5.22 9.28a.75.75 0 010-1.06z" clip-rule="evenodd" /></svg>
                            </button>
                            <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-40 overflow-hidden rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-raised))] p-1.5 shadow-xl">
                                @foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $code => $label)
                                    <a href="{{ route('locale.update', $code) }}"
                                       class="flex items-center justify-between rounded-xl px-3 py-2 text-sm transition hover:bg-brand-500/10 {{ app()->getLocale() === $code ? 'bg-brand-500/10 font-semibold text-brand-500' : '' }}">
                                        <span>{{ $label }}</span>
                                        @if (app()->getLocale() === $code)
                                            <x-icon name="check" class="h-4 w-4 text-brand-500" />
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        {{-- Tema --}}
                        <button @click="$store.theme.toggle()" class="btn btn-ghost !h-10 !w-10 !p-0" :aria-label="$store.theme.value === 'dark' ? '{{ __('common.theme_light') }}' : '{{ __('common.theme_dark') }}'">
                            <span x-show="$store.theme.value === 'dark'" class="block">
                                <x-icon name="sun" class="h-5 w-5" />
                            </span>
                            <span x-show="$store.theme.value === 'light'" x-cloak class="block">
                                <x-icon name="moon" class="h-5 w-5" />
                            </span>
                        </button>

                        {{-- Bell real-time --}}
                        @livewire('layouts.notification-bell')
                    </div>
                </header>

                {{-- Flash --}}
                @if (session('success') || session('error'))
                    <div class="px-4 pt-4 sm:px-6 lg:px-8">
                        @if (session('success'))
                            <div class="flex items-center gap-3 rounded-2xl border border-success-500/30 bg-success-500/10 px-4 py-3 text-sm font-medium text-success-500">
                                <x-icon name="check" class="h-5 w-5 shrink-0" />
                                <span class="flex-1">{{ session('success') }}</span>
                            </div>
                        @endif
                        @if (session('error'))
                            <div class="flex items-center gap-3 rounded-2xl border border-danger-500/30 bg-danger-500/10 px-4 py-3 text-sm font-medium text-danger-500">
                                <x-icon name="warning" class="h-5 w-5 shrink-0" />
                                <span class="flex-1">{{ session('error') }}</span>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Running text / ticker --}}
                <x-running-text />

                {{-- Content --}}
                <main class="flex-1 px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-8">
                    @yield('content')
                </main>
            </div>
        </div>

        {{-- Tabbar mobile --}}
        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-[var(--border-soft)] bg-[rgb(var(--surface-raised)_/_0.95)] backdrop-blur-xl lg:hidden">
            <div class="grid grid-cols-5 gap-1 px-2 py-2">
                @php
                    $tabs = [
                        ['route' => 'dashboard', 'icon' => 'dashboard', 'label' => 'nav.dashboard'],
                        ['route' => 'barang-masuk.index', 'icon' => 'masuk', 'label' => 'nav.masuk'],
                        ['route' => 'barang-keluar.index', 'icon' => 'keluar', 'label' => 'nav.keluar'],
                        ['route' => 'material.index', 'icon' => 'material', 'label' => 'nav.material'],
                        ['route' => 'notifikasi.index', 'icon' => 'bell', 'label' => 'nav.notifikasi'],
                    ];
                @endphp
                @foreach ($tabs as $tab)
                    <a href="{{ route($tab['route']) }}" class="tabbar-item {{ request()->routeIs($tab['route']) ? 'tabbar-item-active' : '' }}">
                        <x-icon :name="$tab['icon']" class="h-5 w-5" />
                        <span class="truncate">{{ __($tab['label']) }}</span>
                    </a>
                @endforeach
            </div>
        </nav>

        @livewireScriptConfig
    </body>
</html>
