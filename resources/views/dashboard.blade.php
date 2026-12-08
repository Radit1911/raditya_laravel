@extends('layouts.app')

@section('title', __('dashboard.title'))
@section('page-title', __('dashboard.title'))
@section('page-subtitle', __('dashboard.subtitle'))

@section('content')
    {{-- ══════════ HERO BANNER PT SURTEC KARIYA ══════════ --}}
    <section class="glass relative overflow-hidden bg-grid p-6 sm:p-8">
        <span class="pointer-events-none absolute inset-0 bg-gradient-to-br from-abyss-700/30 via-transparent to-neon-600/15"></span>
        <span class="pointer-events-none absolute -left-16 -top-24 h-72 w-72 rounded-full bg-brand-600/25 blur-[100px]"></span>
        <span class="pointer-events-none absolute -bottom-28 right-0 h-72 w-72 rounded-full bg-neon-500/15 blur-[90px]"></span>
        <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-brand-400/60 to-transparent"></span>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="min-w-0">
                <span class="inline-flex items-center gap-2 rounded-full border border-brand-500/30 bg-brand-500/10 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.2em] text-brand-400">
                    <span class="relative flex h-1.5 w-1.5">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-400 opacity-75"></span>
                        <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    </span>
                    Real-Time Monitoring
                </span>

                <h2 class="mt-4 text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">
                    {{ __('dashboard.welcome') }},
                    <span class="text-gradient">{{ auth()->user()->name }}</span>
                </h2>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-muted">
                    {{ __('dashboard.subtitle', ['app' => __('app.app.name')]) }}
                </p>

                <div class="mt-5 flex max-w-xl items-center gap-3 sm:gap-4">
                    <svg class="h-16 w-16 shrink-0 drop-shadow-[0_8px_18px_rgba(34,211,238,0.2)] sm:h-[4.5rem] sm:w-[4.5rem]" viewBox="0 0 80 80" role="img" aria-label="{{ __('dashboard.mascot_name') }}">
                        <defs>
                            <linearGradient id="mascot-shell" x1="18" y1="12" x2="62" y2="68" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#67e8f9" />
                                <stop offset="1" stop-color="#3b82f6" />
                            </linearGradient>
                        </defs>
                        <path d="M40 8c-15 0-27 11-27 26v11c0 15 12 27 27 27s27-12 27-27V34C67 19 55 8 40 8Z" fill="url(#mascot-shell)" />
                        <path d="M20 35c0-11 9-20 20-20s20 9 20 20v10c0 11-9 20-20 20s-20-9-20-20V35Z" fill="#0b1a2e" />
                        <path d="M29 39a3.5 3.5 0 1 0 7 0 3.5 3.5 0 0 0-7 0Zm15 0a3.5 3.5 0 1 0 7 0 3.5 3.5 0 0 0-7 0Z" fill="#a5f3fc" />
                        <path d="M33 50c2 3 4.3 4.5 7 4.5s5-1.5 7-4.5" stroke="#67e8f9" stroke-width="2.5" stroke-linecap="round" />
                        <path d="M9 34v12m62-12v12" stroke="#67e8f9" stroke-width="4" stroke-linecap="round" />
                        <circle cx="40" cy="8" r="4" fill="#a5f3fc" />
                    </svg>
                    <div class="min-w-0 rounded-2xl border border-brand-500/20 bg-[rgb(var(--surface-raised)/0.72)] px-3.5 py-2.5 shadow-sm sm:px-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-brand-400">{{ __('dashboard.mascot_name') }} · {{ __('role.' . auth()->user()->role) }}</p>
                        <p class="mt-1 text-xs font-medium leading-relaxed text-[rgb(var(--text-strong))] sm:text-sm">
                            {{ auth()->user()->isAdmin()
                                ? __('dashboard.greeting_admin', ['name' => auth()->user()->name])
                                : __('dashboard.greeting_user', ['name' => auth()->user()->name]) }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="badge badge-info">{{ __('role.' . auth()->user()->role) }}</span>
                    <span class="badge badge-muted">{{ now()->translatedFormat('l, d F Y') }}</span>
                    <span class="badge badge-ok">{{ __('dashboard.system_normal') }}</span>
                </div>
            </div>

            {{-- Ringkasan cepat --}}
            <div class="grid shrink-0 grid-cols-2 gap-3 sm:grid-cols-4 lg:w-80 lg:grid-cols-2">
@foreach ([
                    ['label' => __('dashboard.hari_ini'), 'value' => $masukHariIni, 'icon' => 'masuk', 'color' => 'text-success-400', 'ring' => 'ring-success-500/25 bg-success-500/12'],
                    ['label' => __('dashboard.keluar_hari_ini'), 'value' => $keluarHariIni, 'icon' => 'keluar', 'color' => 'text-brand-400', 'ring' => 'ring-brand-500/25 bg-brand-500/12'],
                    ['label' => __('dashboard.bulan_ini'), 'value' => $ngBulanIni, 'icon' => 'warning', 'color' => 'text-danger-400', 'ring' => 'ring-danger-500/25 bg-danger-500/12'],
                    ['label' => __('dashboard.stok_material'), 'value' => $jumlahMaterial, 'icon' => 'material', 'color' => 'text-neon-400', 'ring' => 'ring-neon-500/25 bg-neon-500/12'],
                ] as $card)
                    <div class="rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-raised)/0.6)] p-3.5 ring-1 {{ $card['ring'] }}">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ $card['label'] }}</p>
                            <x-icon :name="$card['icon']" class="h-4 w-4 shrink-0 {{ $card['color'] }}" />
                        </div>
                        <p class="mt-1.5 text-xl font-extrabold tabular-nums tracking-tight">{{ number_format($card['value']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ══════════ STATISTIK ══════════ --}}
    <div class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('dashboard.total_masuk')" :value="number_format($totalMasuk)" icon="masuk" color="success"
                     :hint="$masukHariIni.' '.__('dashboard.pcs_hari_ini')" />
        <x-stat-card :label="__('dashboard.total_keluar')" :value="number_format($totalKeluar)" icon="keluar" color="brand"
                     :hint="$keluarHariIni.' '.__('dashboard.pcs_hari_ini')" />
        <x-stat-card :label="__('dashboard.total_ng')" :value="number_format($totalNg)" icon="warning" color="danger"
                     :hint="$ngBulanIni.' '.__('dashboard.pcs_bulan_ini')" />
        <x-stat-card :label="__('dashboard.stok_material')" :value="number_format($jumlahMaterial)" icon="material" color="neon"
                     :hint="__('dashboard.total_material_hint')" />
    </div>

    {{-- ══════════ GRAFIK TREN ══════════ --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        @foreach ([
            ['title' => __('dashboard.tren_masuk'), 'data' => $trenMasuk, 'stroke' => '#22c55e', 'fill' => 'rgb(34 197 94 / 0.22)'],
            ['title' => __('dashboard.tren_keluar'), 'data' => $trenKeluar, 'stroke' => '#3b96f8', 'fill' => 'rgb(59 150 248 / 0.22)'],
        ] as $chart)
            @php
                $values = array_column($chart['data'], 'total');
                $max = max($values ?: [1]);
                $max = $max > 0 ? $max : 1;
                $w = 620;
                $h = 190;
                $step = $w / max(count($values) - 1, 1);
                $points = [];
                foreach ($values as $i => $v) {
                    $points[] = round($i * $step, 2).','.round($h - ($v / $max * ($h - 18)) - 6, 2);
                }
                $line = implode(' ', $points);
                $area = '0,'.$h.' '.$line.' '.$w.','.$h;
                $total = array_sum($values);
            @endphp

            <section class="glass p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold">{{ $chart['title'] }}</h3>
                        <p class="text-[11px] text-muted">{{ __('dashboard.last_14_days') }}</p>
                    </div>
                    <span class="rounded-xl px-2.5 py-1.5 text-xs font-bold tabular-nums"
                          style="background: {{ $chart['fill'] }}; color: {{ $chart['stroke'] }};">
                        {{ number_format($total) }}
                    </span>
                </div>

                <div class="mt-4 overflow-hidden">
                    <svg viewBox="0 0 {{ $w }} {{ $h }}" class="h-44 w-full" preserveAspectRatio="none" role="img"
                         aria-label="{{ $chart['title'] }}">
                        <defs>
                            <linearGradient id="grad-{{ $loop->index }}" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="{{ $chart['stroke'] }}" stop-opacity="0.45" />
                                <stop offset="100%" stop-color="{{ $chart['stroke'] }}" stop-opacity="0" />
                            </linearGradient>
                        </defs>

                        @for ($g = 0; $g <= 3; $g++)
                            <line x1="0" y1="{{ $g * $h / 3 }}" x2="{{ $w }}" y2="{{ $g * $h / 3 }}"
                                  stroke="currentColor" stroke-width="1" class="text-[rgb(var(--grid-line))]" opacity="0.25" />
                        @endfor

                        <polygon points="{{ $area }}" fill="url(#grad-{{ $loop->index }})" />
                        <polyline points="{{ $line }}" fill="none" stroke="{{ $chart['stroke'] }}" stroke-width="2.5"
                                  stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke" />

                        @foreach ($points as $i => $pt)
                            @php [$cx, $cy] = explode(',', $pt); @endphp
                            <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3.5" fill="{{ $chart['stroke'] }}" class="drop-shadow" />
                        @endforeach
                    </svg>
                </div>

                <div class="mt-2 flex justify-between text-[10px] text-muted">
                    @foreach ($chart['data'] as $i => $d)
                        @if ($i % 3 === 0 || $i === count($chart['data']) - 1)
                            <span>{{ $d['label'] }}</span>
                        @endif
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>

    {{-- ══════════ DISTRIBUSI & KONDISI ══════════ --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        {{-- Distribusi per Panacipta --}}
        <section class="glass p-5 lg:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold">{{ __('dashboard.grafik_panacipta') }}</h3>
                <a href="{{ route('panacipta.index') }}" class="btn btn-ghost !h-8 !px-3 !text-xs">
                    {{ __('common.all') }}
                    <x-icon name="keluar" class="h-3 w-3 rotate-[-45deg]" />
                </a>
            </div>

            @if ($distribusiPanacipta->isEmpty())
                <p class="mt-6 text-center text-sm text-muted">{{ __('dashboard.belum_ada_data') }}</p>
            @else
                @php $maxDist = max((int) $distribusiPanacipta->max('total_masuk'), 1); @endphp
                <ul class="mt-5 space-y-3.5">
                    @foreach ($distribusiPanacipta as $p)
                        <li>
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="flex min-w-0 items-center gap-2">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-abyss-500 to-brand-700 text-[10px] font-bold text-white">
                                        {{ $p->initials() }}
                                    </span>
                                    <span class="truncate font-semibold">{{ $p->nama }}</span>
                                </span>
                                <span class="shrink-0 font-bold tabular-nums text-brand-400">{{ number_format($p->total_masuk ?? 0) }}</span>
                            </div>
                            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-[rgb(var(--surface-sunken))]">
                                <div class="h-full rounded-full bg-gradient-to-r from-brand-500 via-neon-500 to-abyss-500 transition-all duration-700"
                                     style="width: {{ round((($p->total_masuk ?? 0) / $maxDist) * 100, 1) }}%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Kondisi Barang --}}
        <section class="glass p-5">
            <h3 class="text-sm font-bold">{{ __('dashboard.grafik_kondisi') }}</h3>

            @php
                $totalKondisi = max($kondisi['ok'] + $kondisi['ng'], 1);
                $persenOk = round($kondisi['ok'] / $totalKondisi * 100);
                $persenNg = 100 - $persenOk;
            @endphp

            <div class="mt-6 flex justify-center">
                {{-- Donut --}}
                <div class="relative h-40 w-40">
                    <svg viewBox="0 0 120 120" class="h-full w-full -rotate-90" role="img" aria-label="{{ __('dashboard.grafik_kondisi') }}">
                        <circle cx="60" cy="60" r="46" fill="none" stroke="rgb(var(--surface-sunken))" stroke-width="14" />
                        <circle cx="60" cy="60" r="46" fill="none" stroke="#22c55e" stroke-width="14" stroke-linecap="round"
                                stroke-dasharray="{{ $persenOk * 2.890 }} 289" class="transition-all duration-700" />
                        <circle cx="60" cy="60" r="46" fill="none" stroke="#ef4444" stroke-width="14" stroke-linecap="round"
                                stroke-dasharray="{{ $persenNg * 2.890 }} 289"
                                stroke-dashoffset="{{ -($persenOk * 2.890) }}" class="transition-all duration-700" />
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-extrabold tabular-nums">{{ $persenOk }}%</span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-success-400">{{ __('kondisi.ok') }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <div class="rounded-2xl border border-success-500/25 bg-success-500/10 p-3 text-center">
                    <p class="text-lg font-extrabold tabular-nums text-success-400">{{ number_format($kondisi['ok']) }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">{{ __('kondisi.ok') }}</p>
                </div>
                <div class="rounded-2xl border border-danger-500/25 bg-danger-500/10 p-3 text-center">
                    <p class="text-lg font-extrabold tabular-nums text-danger-400">{{ number_format($kondisi['ng']) }}</p>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-muted">{{ __('kondisi.ng') }}</p>
                </div>
            </div>
        </section>
    </div>

    {{-- ══════════ STOK RENDAH / MUTU / AKTIVITAS ══════════ --}}
    <div class="mt-5 grid gap-5 lg:grid-cols-3">
        {{-- Stok Menipis --}}
        <section class="glass p-5">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold">{{ __('dashboard.stok_rendah') }}</h3>
                <span class="badge badge-warn">{{ $stokTipis->count() }}</span>
            </div>

            @if ($stokTipis->isEmpty())
                <p class="mt-6 text-center text-sm text-muted">{{ __('dashboard.stok_aman') }}</p>
            @else
                <ul class="mt-4 space-y-2.5">
                    @foreach ($stokTipis as $m)
                        <li class="flex items-center justify-between gap-3 rounded-xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] px-3 py-2.5">
                            <span class="min-w-0">
                                <span class="line-clamp-1 block text-xs font-semibold">{{ $m->nama }}</span>
                                <span class="block font-mono text-[10px] text-muted">{{ $m->kode }}</span>
                            </span>
                            <span class="shrink-0 text-right">
                                <span class="block text-xs font-bold tabular-nums {{ $m->isHabis() ? 'text-danger-400' : 'text-volt-400' }}">
                                    {{ number_format($m->stok) }}
                                </span>
                                <span class="block text-[10px] text-muted">/ {{ number_format($m->stok_minimum) }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif

            <a href="{{ route('material.index') }}" class="btn btn-ghost mt-4 w-full !text-xs">
                {{ __('dashboard.lihat_material') }}
            </a>
        </section>

        {{-- Mutu Terakhir (NG) --}}
        <section class="glass p-5">
            <div class="flex items-center justify-between gap-3">
                <h3 class="text-sm font-bold">{{ __('dashboard.mutu_terakhir') }}</h3>
                <a href="{{ route('barang-masuk.index') }}" class="text-[11px] font-semibold text-brand-500 hover:text-brand-400">
                    {{ __('dashboard.lihat_semua') }}
                </a>
            </div>

            @if ($mutuTerakhir->isEmpty())
                <div class="mt-6 flex flex-col items-center gap-2 text-center">
                    <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-success-500/12 text-success-400">
                        <x-icon name="check" class="h-5 w-5" />
                    </span>
                    <p class="text-sm font-semibold text-success-400">{{ __('dashboard.tanpa_ng') }}</p>
                    <p class="text-[11px] text-muted">{{ __('dashboard.tanpa_ng_desc') }}</p>
                </div>
            @else
                <ul class="mt-4 space-y-2.5">
                    @foreach ($mutuTerakhir as $m)
                        <li class="rounded-xl border border-danger-500/20 bg-danger-500/8 px-3 py-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <span class="min-w-0">
                                    <span class="line-clamp-1 block text-xs font-semibold">{{ $m->material->nama }}</span>
                                    <span class="block text-[10px] text-muted">
                                        {{ $m->panacipta->nama }} &middot; {{ $m->tanggal->format('d M Y') }}
                                    </span>
                                </span>
                                <span class="badge badge-ng shrink-0">NG {{ number_format($m->jumlah_ng) }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- Aktivitas Terbaru --}}
        <section class="glass p-5">
            <h3 class="text-sm font-bold">{{ __('dashboard.aktivitas') }}</h3>

            @if ($aktivitas->isEmpty())
                <p class="mt-6 text-center text-sm text-muted">{{ __('dashboard.belum_ada_data') }}</p>
            @else
                <ul class="relative mt-5 space-y-4 before:absolute before:bottom-2 before:left-[15px] before:top-2 before:w-px before:bg-[var(--border-soft)]">
                    @foreach ($aktivitas as $a)
                        @php $d = $a['data']; $isMasuk = $a['tipe'] === 'masuk'; @endphp
                        <li class="relative flex gap-3">
                            <span class="z-10 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl ring-4 ring-[rgb(var(--surface-raised))] {{ $isMasuk ? 'bg-success-500/15 text-success-400' : 'bg-brand-500/15 text-brand-400' }}">
                                <x-icon :name="$isMasuk ? 'masuk' : 'keluar'" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 flex-1 pb-0.5">
                                <span class="line-clamp-1 block text-xs font-semibold">{{ $d->material->nama }}</span>
                                <span class="block text-[10px] text-muted">
                                    {{ $isMasuk ? $d->panacipta->nama : ($d->tujuan ?: $d->penerima ?: '—') }}
                                </span>
                                <span class="mt-1 flex items-center gap-2 text-[10px]">
                                    <span class="font-mono text-brand-400">{{ $d->nomor }}</span>
                                    <span class="font-bold tabular-nums text-strong">{{ $d->jumlah }} {{ $d->material->satuan }}</span>
                                    @if ($d->jumlah_ng > 0)
                                        <span class="badge badge-ng !py-0 !text-[9px]">NG {{ $d->jumlah_ng }}</span>
                                    @endif
                                    <span class="ml-auto text-muted">{{ $d->created_at->diffForHumans(short: true) }}</span>
                                </span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    {{-- ══════════ RINGKASAN MINGGU INI ══════════ --}}
    <section class="glass mt-5 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-bold">{{ __('dashboard.minggu_ini') }}</h3>
                <p class="text-[11px] text-muted">
                    {{ \Carbon\Carbon::parse($mingguIni['periode_mulai'])->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                    &ndash;
                    {{ \Carbon\Carbon::parse($mingguIni['periode_selesai'])->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <a href="{{ route('laporan-mingguan.index') }}" class="btn btn-primary !text-xs">
                <x-icon name="laporan" class="h-4 w-4" />
                {{ __('laporan.title') }}
            </a>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            @foreach ([
                ['label' => __('dashboard.total_masuk'), 'value' => $mingguIni['total_masuk'], 'color' => 'text-success-400'],
                ['label' => __('dashboard.total_keluar'), 'value' => $mingguIni['total_keluar'], 'color' => 'text-brand-400'],
                ['label' => __('dashboard.total_ng'), 'value' => $mingguIni['total_ng'], 'color' => 'text-danger-400'],
                ['label' => __('masuk.title'), 'value' => $mingguIni['barang_masuk'], 'color' => 'text-neon-400'],
                ['label' => __('keluar.title'), 'value' => $mingguIni['barang_keluar'], 'color' => 'text-volt-400'],
            ] as $m)
                <div class="rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] p-3.5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ $m['label'] }}</p>
                    <p class="mt-1.5 text-xl font-extrabold tabular-nums {{ $m['color'] }}">{{ number_format($m['value']) }}</p>
                </div>
            @endforeach
        </div>
    </section>
@endsection