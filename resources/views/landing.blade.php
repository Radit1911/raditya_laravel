<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="theme-color" content="#060d1c" />
        <meta name="description" content="{{ __('app.app.tagline') }} — {{ __('app.app.company') }}" />

        <title>{{ __('app.app.name') }} — {{ __('app.app.company') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('surtec-mark.svg') }}" />

        <script>
            (function () {
                var t = localStorage.getItem('theme') || 'dark';
                document.documentElement.classList.toggle('dark', t === 'dark');
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="bg-electro h-full antialiased">
        {{-- ══════════ NAVBAR ══════════ --}}
        <header class="sticky top-0 z-40 border-b border-[var(--border-soft)] bg-[rgb(var(--surface)_/_0.8)] backdrop-blur-xl">
            <div class="mx-auto flex h-16 max-w-7xl items-center gap-3 px-4 sm:px-6 lg:px-8">
                <a href="{{ route('landing') }}" class="flex items-center gap-3">
                    <x-brand-mark class="h-9" />
                    <span class="hidden sm:block">
                        <span class="block text-sm font-bold tracking-tight">{{ __('app.app.name') }}</span>
                    </span>
                </a>

                <nav class="ml-6 hidden items-center gap-1 md:flex">
                    <a href="#fitur" class="rounded-lg px-3 py-2 text-sm font-medium text-[rgb(var(--text-muted))] transition hover:text-[rgb(var(--text-strong))]">{{ __('landing.nav.features') }}</a>
                    <a href="#alur" class="rounded-lg px-3 py-2 text-sm font-medium text-[rgb(var(--text-muted))] transition hover:text-[rgb(var(--text-strong))]">{{ __('landing.nav.workflow') }}</a>
                    <a href="#hak-akses" class="rounded-lg px-3 py-2 text-sm font-medium text-[rgb(var(--text-muted))] transition hover:text-[rgb(var(--text-strong))]">{{ __('landing.nav.permissions') }}</a>
                </nav>

                <div class="ml-auto flex items-center gap-2">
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
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>
                    </div>

                    {{-- Tema --}}
                    <button x-data @click="$store.theme.toggle()" class="btn btn-ghost !h-10 !w-10 !p-0">
                        <span x-show="$store.theme.value === 'dark'"><x-icon name="sun" class="h-5 w-5" /></span>
                        <span x-show="$store.theme.value === 'light'" x-cloak><x-icon name="moon" class="h-5 w-5" /></span>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary !h-10 !px-4 !text-xs">
                            <x-icon name="dashboard" class="h-4 w-4" />
                            {{ __('nav.dashboard') }}
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Running text --}}
        <x-running-text />

        {{-- ══════════ HERO / BANNER ══════════ --}}
        <section class="relative overflow-hidden">
            <div class="bg-grid pointer-events-none absolute inset-0 opacity-[0.35]"></div>

            <div class="relative mx-auto max-w-7xl px-4 pb-16 pt-14 sm:px-6 sm:pb-20 sm:pt-20 lg:px-8 lg:pb-24 lg:pt-24">
                <div class="grid items-center gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:gap-16">
                    {{-- Copy --}}
                    <div class="page-enter">
                        <span class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/10 px-3.5 py-1.5 text-[11px] font-bold uppercase tracking-[0.16em] text-brand-400">
                            <span class="relative flex h-1.5 w-1.5">
                                <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-neon-400 opacity-75"></span>
                                <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-neon-400"></span>
                            </span>
                            {{ __('landing.hero.monitoring') }}
                        </span>

                        <h1 class="mt-6 text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl lg:text-6xl">
                            <span class="text-gradient">{{ __('landing.hero.title') }}</span><br />
                            <span class="text-[rgb(var(--text-strong))]">Panacipta</span>
                        </h1>

                        <p class="mt-5 max-w-xl text-base leading-relaxed text-[rgb(var(--text-muted))] sm:text-lg">
                            {{ __('landing.hero.description') }}
                        </p>

                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            @guest
                                <a href="{{ route('login', ['role' => 'admin']) }}" class="btn btn-primary !px-6 !py-3 !text-sm">
                                    <x-icon name="shield" class="h-5 w-5" />
                                    {{ __('role.admin') }}
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-ghost !px-6 !py-3 !text-sm">
                                    <x-icon name="user" class="h-5 w-5" />
                                    {{ __('auth.register_user') }}
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="btn btn-primary !px-6 !py-3 !text-sm">
                                    <x-icon name="dashboard" class="h-5 w-5" />
                                    {{ __('nav.dashboard') }}
                                </a>
                            @endguest
                        </div>

                        {{-- Trust bar --}}
                        <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4">
                            @foreach ([
                                ['label' => 'Material', 'value' => number_format(\App\Models\Material::count())],
                                ['label' => 'Panacipta', 'value' => number_format(\App\Models\Panacipta::count())],
                                ['label' => __('landing.hero.transactions'), 'value' => number_format(\App\Models\BarangMasuk::count() + \App\Models\BarangKeluar::count())],
                            ] as $stat)
                                <div class="glass rounded-2xl px-4 py-3">
                                    <dd class="text-2xl font-extrabold tabular-nums text-brand-400">{{ $stat['value'] }}</dd>
                                    <dt class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[rgb(var(--text-muted))]">{{ $stat['label'] }}</dt>
                                </div>
                            @endforeach
                        </dl>
                    </div>

                    {{-- Banner visual --}}
                    <div class="relative page-enter">
                        <div class="absolute -inset-6 rounded-[3rem] bg-gradient-to-tr from-brand-500/25 via-abyss-600/15 to-neon-500/20 blur-3xl"></div>

                        <div class="glass glow-brand relative overflow-hidden rounded-[2.25rem] p-1.5">
                            {{-- grid + scan --}}
                            <div class="pointer-events-none absolute inset-0 rounded-[2.25rem]">
                                <div class="absolute inset-x-0 top-0 h-32 animate-scan bg-gradient-to-b from-transparent via-neon-400/[0.07] to-transparent"></div>
                            </div>

                            <div class="relative rounded-[1.9rem] bg-gradient-to-br from-abyss-950 via-[rgb(var(--surface-sunken))] to-brand-950 p-7 sm:p-9">
                                {{-- Logo mark --}}
                                <div class="flex items-start justify-between gap-4">
                                    <x-brand-mark class="h-12" />

                                    <span class="hidden shrink-0 rounded-lg border border-white/10 bg-white/5 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-white/70 sm:block">
                                        EST. 2019
                                    </span>
                                </div>

                                {{-- Divider --}}
                                <div class="my-6 h-px bg-gradient-to-r from-brand-500/50 via-neon-400/30 to-transparent"></div>

                                {{-- Specs --}}
                                <div class="grid grid-cols-2 gap-3">
                                    @foreach ([
                                        ['icon' => 'shield', 'label' => __('landing.hero.system'), 'value' => __('landing.hero.quality_control')],
                                        ['icon' => 'trend-up', 'label' => __('landing.hero.focus'), 'value' => __('landing.hero.traceability')],
                                        ['icon' => 'chart', 'label' => __('landing.hero.output'), 'value' => __('landing.hero.realtime_report')],
                                        ['icon' => 'box', 'label' => __('landing.hero.module'), 'value' => __('landing.hero.material_ng_ok')],
                                    ] as $spec)
                                        <div class="rounded-2xl border border-white/[0.07] bg-white/[0.04] p-3.5 transition hover:border-brand-400/40 hover:bg-white/[0.07]">
                                            <x-icon :name="$spec['icon']" class="h-4 w-4 text-brand-300" />
                                            <p class="mt-2 text-[9px] font-bold uppercase tracking-[0.18em] text-white/45">{{ $spec['label'] }}</p>
                                            <p class="mt-0.5 text-[13px] font-bold text-white">{{ $spec['value'] }}</p>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Footer bar --}}
                                <div class="mt-6 flex items-center justify-between gap-3 rounded-2xl border border-white/[0.07] bg-black/25 px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="relative flex h-2 w-2">
                                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-success-400 opacity-75"></span>
                                            <span class="relative inline-flex h-2 w-2 rounded-full bg-success-400"></span>
                                        </span>
                                        <span class="text-[11px] font-semibold text-white/80">{{ __('landing.hero.active') }}</span>
                                    </div>
                                    <span class="font-mono text-[10px] uppercase tracking-widest text-white/40">ISO-9001 · APD</span>
                                </div>
                            </div>
                        </div>

                        {{-- Floating chips --}}
                        <div class="absolute -left-4 top-1/3 hidden animate-float rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-raised))] px-3.5 py-2.5 shadow-xl lg:block">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-danger-500/15 text-danger-400">
                                    <x-icon name="warning" class="h-3.5 w-3.5" />
                                </span>
                                <div>
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-[rgb(var(--text-muted))]">Alert</p>
                                    <p class="text-xs font-bold">{{ __('notifikasi.new_ng') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -right-4 bottom-10 hidden animate-float rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-raised))] px-3.5 py-2.5 shadow-xl lg:block" style="animation-delay: -3.5s">
                            <div class="flex items-center gap-2">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-500/15 text-brand-400">
                                    <x-icon name="chart" class="h-3.5 w-3.5" />
                                </span>
                                <div>
                                    <p class="text-[9px] font-bold uppercase tracking-wider text-[rgb(var(--text-muted))]">Report</p>
                                    <p class="text-xs font-bold">{{ __('laporan.title') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ══════════ FITUR ══════════ --}}
        <section id="fitur" class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-400">{{ __('landing.features.eyebrow') }}</span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    {{ __('landing.features.title') }} <span class="text-gradient">{{ __('landing.features.title_highlight') }}</span>
                </h2>
                <p class="mt-4 text-[rgb(var(--text-muted))]">
                    {{ __('landing.features.description') }}
                </p>
            </div>

            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    ['icon' => 'masuk', 'color' => 'brand', 'key' => 'incoming'],
                    ['icon' => 'keluar', 'color' => 'neon', 'key' => 'outgoing'],
                    ['icon' => 'warning', 'color' => 'danger', 'key' => 'alerts'],
                    ['icon' => 'photo', 'color' => 'volt', 'key' => 'photos'],
                    ['icon' => 'laporan', 'color' => 'brand', 'key' => 'reports'],
                    ['icon' => 'shield', 'color' => 'neon', 'key' => 'access'],
                ] as $f)
                    <div class="glass group p-6 transition duration-300 hover:-translate-y-1.5 hover:shadow-glow">
                        @php
                            $iconBg = [
                                'brand' => 'from-brand-500/20 to-abyss-600/10 text-brand-400',
                                'neon' => 'from-neon-500/20 to-brand-500/10 text-neon-400',
                                'danger' => 'from-danger-500/20 to-volt-500/10 text-danger-400',
                                'volt' => 'from-volt-500/20 to-neon-500/10 text-volt-400',
                            ][$f['color']];
                        @endphp

                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br {{ $iconBg }} transition duration-300 group-hover:scale-110">
                            <x-icon :name="$f['icon']" class="h-6 w-6" />
                        </span>

                        <h3 class="mt-4 text-base font-bold">{{ __('landing.features.' . $f['key'] . '_title') }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[rgb(var(--text-muted))]">{{ __('landing.features.' . $f['key'] . '_text') }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ══════════ ALUR KERJA ══════════ --}}
        <section id="alur" class="relative border-y border-[var(--border-soft)] bg-[rgb(var(--surface-sunken))]/40">
            <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-neon-400">{{ __('landing.workflow.eyebrow') }}</span>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                        {{ __('landing.workflow.title_before') }} <span class="text-gradient">{{ __('landing.workflow.title_highlight') }}</span>
                    </h2>
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-4">
                    @foreach ([
                        ['n' => '01', 'key' => 'master'],
                        ['n' => '02', 'key' => 'incoming'],
                        ['n' => '03', 'key' => 'outgoing'],
                        ['n' => '04', 'key' => 'monitoring'],
                    ] as $step)
                        <div class="glass relative p-6">
                            <span class="text-3xl font-extrabold text-gradient opacity-70">{{ $step['n'] }}</span>
                            <h3 class="mt-3 text-sm font-bold">{{ __('landing.workflow.' . $step['key'] . '_title') }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-[rgb(var(--text-muted))]">{{ __('landing.workflow.' . $step['key'] . '_text') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ══════════ HAK AKSES ══════════ --}}
        <section id="hak-akses" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-brand-400">{{ __('landing.permissions.eyebrow') }}</span>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                    {{ __('landing.permissions.title_before') }} <span class="text-gradient">{{ __('landing.permissions.title_highlight') }}</span>
                </h2>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-2">
                @foreach ([
                    ['role' => 'admin', 'icon' => 'shield', 'color' => 'brand', 'perms' => range(1, 5)],
                    ['role' => 'user', 'icon' => 'eye', 'color' => 'neon', 'perms' => range(1, 5)],
                ] as $r)
                    <div class="glass overflow-hidden p-6">
                        <div class="flex items-center gap-4">
                            @php
                                $iconBg = $r['color'] === 'brand'
                                    ? 'from-brand-500/25 to-abyss-600/10 text-brand-400'
                                    : 'from-neon-500/25 to-brand-500/10 text-neon-400';
                            @endphp
                            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $iconBg }}">
                                <x-icon :name="$r['icon']" class="h-7 w-7" />
                            </span>
                            <div>
                                <h3 class="text-lg font-extrabold">{{ __('role.' . $r['role']) }}</h3>
                                <p class="text-sm text-[rgb(var(--text-muted))]">{{ __('landing.permissions.' . $r['role'] . '_desc') }}</p>
                            </div>
                        </div>

                        <ul class="mt-6 space-y-3">
                            @foreach ($r['perms'] as $permission)
                                <li class="flex items-start gap-2.5 text-sm">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-success-500/15 text-success-400">
                                        <x-icon name="check" class="h-3 w-3" />
                                    </span>
                                    <span class="text-[rgb(var(--text-muted))]">{{ __('landing.permissions.' . $r['role'] . '_' . $permission) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ══════════ CTA ══════════ --}}
        <section class="mx-auto max-w-7xl px-4 pb-20 sm:px-6 lg:px-8">
            <div class="glass glow-brand-lg relative overflow-hidden rounded-[2.5rem] p-10 text-center sm:p-16">
                <div class="pointer-events-none absolute inset-0 bg-grid opacity-25"></div>
                <div class="relative">
                    <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                        {{ __('landing.cta.title_before') }} <span class="text-gradient">{{ __('landing.cta.title_highlight') }}</span> {{ __('landing.cta.title_after') }}
                    </h2>
                    <p class="mx-auto mt-4 max-w-xl text-[rgb(var(--text-muted))]">
                        {{ __('landing.cta.description') }}
                    </p>

                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        @guest
                            <a href="{{ route('login', ['role' => 'admin']) }}" class="btn btn-primary !px-7 !py-3">
                                <x-icon name="shield" class="h-4 w-4" />
                                {{ __('role.admin') }}
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-ghost !px-7 !py-3">
                                <x-icon name="user" class="h-4 w-4" />
                                {{ __('auth.register_user') }}
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-primary !px-7 !py-3">{{ __('nav.dashboard') }}</a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        {{-- ══════════ FOOTER ══════════ --}}
        <footer class="border-t border-[var(--border-soft)] bg-[rgb(var(--surface-sunken))]/50">
            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 sm:px-6 lg:flex-row lg:px-8">
                <div class="flex items-center gap-3">
                    <x-brand-mark class="h-9" />
                    <div>
                        <p class="text-sm font-bold">{{ __('app.app.name') }}</p>
                        <p class="text-[11px] text-[rgb(var(--text-muted))]">{{ __('app.app.tagline') }}</p>
                    </div>
                </div>

                <p class="text-center text-xs text-[rgb(var(--text-muted))]">
                    &copy; {{ now()->year }} {{ __('app.app.company') }} · {{ __('landing.footer.rights') }}
                </p>
            </div>
        </footer>
    </body>
</html>
