<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="theme-color" content="#060d1c" />

        <title>{{ $title ?? __('app.app.name') }} — {{ __('app.app.company') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('surtec-mark.svg') }}" />

        {{-- Terapkan tema sebelum render agar tidak berkedip (FOUC). --}}
        <script>
            (function () {
                var t = localStorage.getItem('theme') || 'dark';
                document.documentElement.classList.toggle('dark', t === 'dark');
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>

    <body class="bg-electro h-full antialiased">
        <div class="grid min-h-full lg:grid-cols-2">
            {{-- ══════════ PANEL BRAND ══════════ --}}
            <aside class="relative hidden overflow-hidden lg:flex lg:flex-col lg:justify-between bg-grid p-10 xl:p-14">
                <span class="pointer-events-none absolute inset-0 bg-gradient-to-br from-abyss-700/25 via-transparent to-neon-600/12"></span>
                <span class="pointer-events-none absolute -left-24 top-1/4 h-96 w-96 rounded-full bg-brand-600/25 blur-[110px]"></span>
                <span class="pointer-events-none absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-neon-500/18 blur-[100px]"></span>

                <a href="{{ route('landing') }}" class="relative flex items-center gap-3">
                    <x-brand-mark class="h-12" />
                    <span>
                        <span class="block text-base font-bold tracking-tight">{{ __('app.app.name') }}</span>
                    </span>
                </a>

                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full border border-success-500/30 bg-success-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-success-400">
                        <span class="relative flex h-1.5 w-1.5">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-success-500 opacity-75"></span>
                            <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-success-500"></span>
                        </span>
                        Live System
                    </span>

                    <h2 class="mt-6 text-4xl font-extrabold leading-[1.08] tracking-tight xl:text-5xl">
                        <span class="text-gradient">{{ __('app.app.tagline') }}</span>
                    </h2>

                    <p class="mt-5 max-w-md text-sm leading-relaxed text-muted">
                        {{ __('auth.hero_desc') }}
                    </p>

                    <ul class="mt-8 space-y-3">
                        @foreach ([
                            ['icon' => 'shield', 'text' => __('auth.hero_f1')],
                            ['icon' => 'chart', 'text' => __('auth.hero_f2')],
                            ['icon' => 'warning', 'text' => __('auth.hero_f3')],
                            ['icon' => 'globe', 'text' => __('auth.hero_f4')],
                        ] as $feat)
                            <li class="flex items-center gap-3 text-sm text-muted">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand-500/12 text-brand-400 ring-1 ring-brand-500/20">
                                    <x-icon :name="$feat['icon']" class="h-4 w-4" />
                                </span>
                                {{ $feat['text'] }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="relative">
                    <x-running-text speed="fast" />
                    <p class="mt-4 text-[11px] text-muted">
                        &copy; {{ date('Y') }} {{ __('app.app.company') }} — {{ __('app.app.tagline') }}
                    </p>
                </div>
            </aside>

            {{-- ══════════ FORM ══════════ --}}
            <main class="flex flex-col">
                <div class="flex items-center justify-between gap-2 px-5 py-5 sm:px-8">
                    <a href="{{ route('landing') }}" class="flex items-center gap-2.5 lg:hidden">
                        <x-brand-mark class="h-9" />
                        <span class="text-sm font-bold tracking-tight">{{ __('app.app.name') }}</span>
                    </a>

                    <div class="ml-auto flex items-center gap-2">
                        <a href="{{ route('landing') }}" class="btn btn-ghost !h-10 !gap-1.5 !px-2.5 sm:!px-3">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span class="text-xs font-semibold">{{ __('auth.back_to_home') }}</span>
                        </a>

                        {{-- Bahasa --}}
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false" class="btn btn-ghost !h-10 !gap-1.5 !px-2.5">
                                <x-icon name="globe" class="h-4 w-4" />
                                <span class="text-xs font-bold uppercase">{{ app()->getLocale() }}</span>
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
                        <button x-data @click="$store.theme.toggle()" class="btn btn-ghost !h-10 !w-10 !p-0"
                                :aria-label="$store.theme.value === 'dark' ? '{{ __('common.theme_light') }}' : '{{ __('common.theme_dark') }}'">
                            <span x-show="$store.theme.value === 'dark'" class="block"><x-icon name="sun" class="h-5 w-5" /></span>
                            <span x-show="$store.theme.value === 'light'" x-cloak class="block"><x-icon name="moon" class="h-5 w-5" /></span>
                        </button>
                    </div>
                </div>

                <div class="flex flex-1 items-center justify-center px-5 pb-12 sm:px-8">
                    <div class="w-full max-w-md">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>

        @livewireScriptConfig
    </body>
</html>