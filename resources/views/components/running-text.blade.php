@props(['speed' => 'slow'])

<div class="relative border-b border-[var(--border-soft)] bg-gradient-to-r from-brand-500/12 via-abyss-500/10 to-neon-500/12 py-1.5">
    <div class="marquee-viewport">
        <div class="marquee-track {{ $speed === 'slow' ? 'marquee-track-slow' : '' }}">
            @for ($i = 0; $i < 2; $i++)
                <div class="flex shrink-0 items-center gap-8 px-6">
                    <span class="text-[11px] font-bold uppercase tracking-[0.28em] text-brand-400">PT SURTEC KARIYA INDONESIA</span>
                    <span class="h-1 w-1 rounded-full bg-brand-400/60"></span>
                    <span class="text-[11px] font-medium tracking-wide text-[rgb(var(--text-muted))]">{{ __('app.app.tagline') }}</span>
                    <span class="h-1 w-1 rounded-full bg-neon-400/60"></span>
                    <span class="text-[11px] font-medium tracking-wide text-[rgb(var(--text-muted))]">{{ __('landing.running.precision') }} • {{ __('landing.running.quality') }} • {{ __('landing.running.traceability') }}</span>
                    <span class="h-1 w-1 rounded-full bg-brand-400/60"></span>
                    <span class="text-[11px] font-medium tracking-wide text-[rgb(var(--text-muted))]">{{ __('landing.running.material_control') }}</span>
                    <span class="h-1 w-1 rounded-full bg-volt-400/60"></span>
                    <span class="text-[11px] font-medium tracking-wide text-[rgb(var(--text-muted))]">Real-Time • {{ __('landing.running.ui_mode') }}</span>
                </div>
            @endfor
        </div>
    </div>

    <!-- scanline glow subtle -->
    <span class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-neon-400/40 to-transparent"></span>
</div>
