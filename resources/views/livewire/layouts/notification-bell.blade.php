<div class="relative" x-data="{ open: @entangle('open').live }" @click.outside="open = false">
    <button
        @click="$wire.toggle()"
        wire:poll.15s="poll"
        class="btn btn-ghost relative !h-10 !w-10 !p-0"
        aria-label="{{ __('nav.notifikasi') }}"
    >
        <x-icon name="bell" class="h-5 w-5" />

        @if ($unread > 0)
            <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-danger-500 px-1.5 text-[10px] font-bold text-white shadow-lg shadow-danger-500/50 ring-2 ring-[rgb(var(--surface))]">
                {{ $unread > 99 ? '99+' : $unread }}
            </span>
            <span class="absolute -right-0.5 -top-0.5 h-5 w-5 animate-ping rounded-full bg-danger-500/40"></span>
        @endif
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-2 opacity-0 scale-95"
        x-transition:enter-end="translate-y-0 opacity-100 scale-100"
        class="absolute right-0 mt-2 w-[min(22rem,calc(100vw-2rem))] origin-top-right overflow-hidden rounded-3xl border border-[var(--border-soft)] bg-[rgb(var(--surface-raised))] shadow-2xl"
    >
        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-[var(--border-soft)] px-4 py-3">
            <div class="flex items-center gap-2">
                <x-icon name="notifikasi" class="h-4 w-4 text-brand-400" />
                <span class="text-sm font-bold">{{ __('notifikasi.title') }}</span>
            </div>
            @if ($unread > 0)
                <button @click="$wire.markAllRead()" class="text-[11px] font-semibold text-brand-400 hover:underline">
                    {{ __('notifikasi.mark_all_read') }}
                </button>
            @endif
        </div>

        {{-- List --}}
        <div class="max-h-[22rem] overflow-y-auto">
            @forelse ($items as $item)
                <div class="group relative flex gap-3 border-b border-[var(--border-soft)]/60 px-4 py-3 transition hover:bg-brand-500/[0.06] {{ $item['is_read'] ? 'opacity-60' : '' }}">
                    <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-xl {{ $item['type'] === 'ng' ? 'bg-danger-500/15 text-danger-400' : 'bg-brand-500/15 text-brand-400' }}">
                        <x-icon :name="$item['type'] === 'ng' ? 'warning' : 'notifikasi'" class="h-4 w-4" />
                    </span>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-start gap-2">
                            <p class="line-clamp-1 flex-1 text-[13px] font-semibold">{{ $item['title'] }}</p>
                            @unless ($item['is_read'])
                                <span class="mt-1 h-2 w-2 shrink-0 rounded-full bg-brand-400"></span>
                            @endunless
                        </div>
                        <p class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-[rgb(var(--text-muted))]">{{ $item['message'] }}</p>
                        <span class="mt-1 block text-[10px] font-medium uppercase tracking-wider text-[rgb(var(--text-muted))]/70">{{ $item['time'] }}</span>
                    </div>

                    @unless ($item['is_read'])
                        <button @click="$wire.markRead({{ $item['id'] }})" class="absolute inset-0 opacity-0" aria-label="{{ __('notifikasi.mark_read') }}"></button>
                    @endunless
                </div>
            @empty
                <div class="flex flex-col items-center justify-center gap-2 px-4 py-10 text-center">
                    <x-icon name="notifikasi" class="h-8 w-8 text-[rgb(var(--text-muted))]/40" />
                    <p class="text-sm text-[rgb(var(--text-muted))]">{{ __('notifikasi.empty') }}</p>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        <a href="{{ route('notifikasi.index') }}" class="block border-t border-[var(--border-soft)] px-4 py-3 text-center text-xs font-semibold text-brand-400 transition hover:bg-brand-500/10">
            {{ __('notifikasi.title') }} →
        </a>
    </div>
</div>
