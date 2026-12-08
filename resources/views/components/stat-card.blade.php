@props([
    'label',
    'value',
    'icon' => 'box',
    'color' => 'brand',
    'hint' => null,
    'trend' => null,
    'trendUp' => null,
])

@php
    $palettes = [
        'brand' => ['from-brand-500/20 to-abyss-600/10', 'text-brand-400', 'ring-brand-500/20'],
        'neon' => ['from-neon-500/20 to-brand-500/10', 'text-neon-400', 'ring-neon-500/20'],
        'success' => ['from-success-500/20 to-neon-500/10', 'text-success-400', 'ring-success-500/20'],
        'danger' => ['from-danger-500/20 to-volt-500/10', 'text-danger-400', 'ring-danger-500/20'],
        'volt' => ['from-volt-500/20 to-neon-500/10', 'text-volt-400', 'ring-volt-500/20'],
    ];
    [$bg, $fg, $ring] = $palettes[$color] ?? $palettes['brand'];
@endphp

<div class="glass stat-card group p-5">
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[rgb(var(--text-muted))]">{{ $label }}</p>
            <p class="mt-2 text-3xl font-extrabold tabular-nums tracking-tight sm:text-[2.1rem]">
                {{ $value }}
            </p>
            @if ($hint)
                <p class="mt-1.5 flex items-center gap-1 text-xs text-[rgb(var(--text-muted))]">
                    @if ($trendUp === true)
                        <x-icon name="trend-up" class="h-3.5 w-3.5 text-success-400" />
                    @elseif ($trendUp === false)
                        <x-icon name="trend-down" class="h-3.5 w-3.5 text-danger-400" />
                    @endif
                    <span class="truncate">{{ $hint }}</span>
                </p>
            @endif
        </div>

        <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $bg }} {{ $fg }} ring-1 {{ $ring }} transition duration-300 group-hover:scale-110">
            <x-icon :name="$icon" class="h-6 w-6" />
        </span>
    </div>
</div>
