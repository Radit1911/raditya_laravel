<div>
    {{-- ══════════ STATISTIK ══════════ --}}
    <div class="grid grid-cols-3 gap-3 sm:gap-4">
        <x-stat-card :label="__('notifikasi.semua')" :value="number_format($this->statistik()['semua'])" icon="bell" color="brand" />
        <x-stat-card :label="__('notifikasi.belum_dibaca')" :value="number_format($this->statistik()['belum'])" icon="warning" color="volt" />
        <x-stat-card :label="__('kondisi.ng')" :value="number_format($this->statistik()['ng'])" icon="warning" color="danger" />
    </div>

    {{-- ══════════ FILTER BAR ══════════ --}}
    <div class="glass mt-5 p-4">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" wire:model.live.debounce.400ms="cari" class="input !pl-10"
                       placeholder="{{ __('common.search') }} {{ __('notifikasi.title') }}..." />
            </div>

            <div class="grid grid-cols-3 gap-2">
                @foreach ([
                    'semua' => __('notifikasi.semua'),
                    'belum' => __('notifikasi.belum_dibaca'),
                    'ng' => __('kondisi.ng'),
                ] as $value => $label)
                    <button wire:click="setFilter('{{ $value }}')"
                            class="btn !text-xs {{ $filter === $value ? 'btn-primary' : 'btn-ghost' }}">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            @if ($this->statistik()['belum'] > 0)
                <button wire:click="markAllRead" class="btn btn-ghost whitespace-nowrap !text-xs lg:ml-2">
                    <x-icon name="check" class="h-4 w-4" />
                    {{ __('notifikasi.mark_all_read') }}
                </button>
            @endif
        </div>
    </div>

    {{-- ══════════ DAFTAR ══════════ --}}
    <div class="mt-5 space-y-3" wire:poll.20s>
        @forelse ($rows as $row)
            @php
                $palette = match ($row->severity) {
                    'danger' => ['border-danger-500/25', 'bg-danger-500/8', 'bg-danger-500/15 text-danger-400', 'warning'],
                    'warning' => ['border-volt-500/25', 'bg-volt-500/8', 'bg-volt-500/15 text-volt-400', 'warning'],
                    'success' => ['border-success-500/25', 'bg-success-500/8', 'bg-success-500/15 text-success-400', 'check'],
                    default => ['border-brand-500/25', 'bg-brand-500/8', 'bg-brand-500/15 text-brand-400', 'bell'],
                };
            @endphp

            <article wire:key="ntf-{{ $row->id }}"
                     class="glass flex items-start gap-4 border {{ $palette[0] }} p-4 {{ $row->is_read ? 'opacity-70' : '' }}">
                <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl {{ $palette[2] }}">
                    <x-icon :name="$palette[3]" class="h-5 w-5" />
                    @if ($row->type === 'ng' && ! $row->is_read)
                        <span class="absolute -right-0.5 -top-0.5 flex h-3 w-3">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-danger-500 opacity-75"></span>
                            <span class="relative inline-flex h-3 w-3 rounded-full bg-danger-500"></span>
                        </span>
                    @endif
                </span>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm font-bold {{ $row->is_read ? '' : 'text-strong' }}">{{ $row->title }}</h3>
                        @if ($row->type === 'ng')
                            <span class="badge badge-ng !py-0">{{ __('kondisi.ng') }}</span>
                        @endif
                        @unless ($row->is_read)
                            <span class="badge badge-info !py-0">{{ __('notifikasi.belum_dibaca') }}</span>
                        @endunless
                    </div>

                    <p class="mt-1 break-words text-xs leading-relaxed text-muted">{{ $row->message }}</p>

                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <span class="text-[10px] text-muted">{{ $row->created_at->diffForHumans() }}</span>

                        @if ($row->url)
                            <a href="{{ $row->url }}" class="btn btn-ghost !h-7 !px-2.5 !text-[10px]">
                                {{ __('notifikasi.lihat') }}
                                <x-icon name="keluar" class="h-3 w-3 rotate-[-45deg]" />
                            </a>
                        @endif

                        @unless ($row->is_read)
                            <button wire:click="markRead({{ $row->id }})" class="btn btn-ghost !h-7 !px-2.5 !text-[10px]">
                                <x-icon name="check" class="h-3 w-3" />
                                {{ __('notifikasi.mark_read') }}
                            </button>
                        @endif

                        <button wire:click="delete({{ $row->id }})"
                                class="btn btn-ghost !h-7 !px-2.5 !text-[10px] hover:!border-danger-500 hover:text-danger-500">
                            <x-icon name="trash" class="h-3 w-3" />
                            {{ __('notifikasi.hapus') }}
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="glass flex flex-col items-center gap-3 p-12 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500/10 text-brand-400">
                    <x-icon name="bell" class="h-7 w-7" />
                </span>
                <p class="text-sm font-semibold">{{ __('notifikasi.empty') }}</p>
                <p class="text-xs text-muted">{{ __('notifikasi.empty_desc') }}</p>
            </div>
        @endforelse
    </div>

    @if ($rows->hasPages())
        <div class="mt-4">
            {{ $rows->links() }}
        </div>
    @endif
</div>