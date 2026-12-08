{{-- `.visible` menghentikan polling saat tab tidak aktif agar server tidak terbebani --}}
<div wire:poll.30s.visible>
    {{-- ══════════ STATISTIK ══════════ --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('laporan.title')" :value="number_format($this->statistik()['total'])" icon="laporan" color="brand" />
        <x-stat-card :label="__('dashboard.total_masuk')" :value="number_format($this->statistik()['total_masuk'])" icon="masuk" color="success" />
        <x-stat-card :label="__('dashboard.total_keluar')" :value="number_format($this->statistik()['total_keluar'])" icon="keluar" color="neon" />
        <x-stat-card :label="__('dashboard.total_ng')" :value="number_format($this->statistik()['total_ng'])" icon="warning" color="danger" />
    </div>

    {{-- ══════════ FILTER BAR ══════════ --}}
    <div class="glass mt-5 p-4">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" wire:model.live.debounce.400ms="cari" class="input !pl-10"
                       placeholder="{{ __('common.search') }} {{ __('laporan.ringkasan') }}..." />
            </div>

            <div class="grid grid-cols-2 gap-2">
                <select wire:model.live="tahun" class="input">
                    <option value="">{{ __('laporan.tahun') }}</option>
                    @foreach (range((int) now()->format('o'), (int) now()->format('o') - 4) as $y)
                        <option value="{{ $y }}">{{ $y }}</option>
                    @endforeach
                    @foreach ($tahunTersedia as $y)
                        @if ($y < ((int) now()->format('o') - 4)) <option value="{{ $y }}">{{ $y }}</option> @endif
                    @endforeach
                </select>
                <button wire:click="resetFilter" class="btn btn-ghost !text-xs">{{ __('laporan.reset') }}</button>
            </div>

            @if (auth()->user()->isAdmin())
                <button wire:click="create" class="btn btn-primary whitespace-nowrap lg:ml-2">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('laporan.generate') }}
                </button>
            @endif
        </div>

        @unless (auth()->user()->isAdmin())
            <div class="mt-3 flex items-center gap-2 rounded-xl border border-volt-500/25 bg-volt-500/10 px-3 py-2 text-xs font-medium text-volt-400">
                <x-icon name="eye" class="h-4 w-4 shrink-0" />
                {{ __('common.view_only') }}
            </div>
        @endunless
    </div>

    {{-- ══════════ TABEL ══════════ --}}
    <div class="glass mt-5 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-electro">
                <thead>
                    <tr>
                        <th>
                            <button wire:click="sort('periode_mulai')" class="inline-flex items-center gap-1 hover:text-brand-400">
                                {{ __('laporan.periode') }}
                                @if ($sortBy === 'periode_mulai') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th class="text-right">{{ __('laporan.total_masuk') }}</th>
                        <th class="text-right">{{ __('laporan.total_keluar') }}</th>
                        <th class="text-center">{{ __('laporan.total_ng') }}</th>
                        <th>{{ __('laporan.ringkasan') }}</th>
                        <th class="text-center">{{ __('laporan.status') }}</th>
                        <th class="text-right">{{ __('laporan.aksi') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rows as $row)
                        <tr wire:key="lap-{{ $row->id }}">
                            <td class="whitespace-nowrap text-xs">
                                {{ \Carbon\Carbon::parse($row->periode_mulai)->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                                &ndash;
                                {{ \Carbon\Carbon::parse($row->periode_selesai)->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                            </td>
                            <td class="text-right text-sm font-bold tabular-nums text-success-400">{{ number_format($row->total_masuk) }}</td>
                            <td class="text-right text-sm font-bold tabular-nums text-brand-400">{{ number_format($row->total_keluar) }}</td>
                            <td class="text-center">
                                @if ($row->total_ng > 0)
                                    <span class="badge badge-ng">{{ number_format($row->total_ng) }}</span>
                                @else
                                    <span class="text-xs text-muted">—</span>
                                @endif
                            </td>
                            <td class="max-w-xs">
                                <p class="line-clamp-2 text-[11px] text-muted">{{ $row->ringkasan ?: '—' }}</p>
                            </td>
                            <td class="text-center"><x-status-badge :status="$row->status" /></td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('laporan-mingguan.pdf', $row) }}"
                                       class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                       title="{{ __('laporan.download') }}" aria-label="{{ __('laporan.download') }}">
                                        <x-icon name="download" class="h-4 w-4" />
                                    </a>
                                    <button wire:click="detail({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                            title="{{ __('laporan.detail') }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </button>
                                    @if (auth()->user()->isAdmin())
                                        <button wire:click="togglePublish({{ $row->id }})"
                                                class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                                title="{{ $row->status === 'published' ? __('laporan.draft') : __('laporan.publish') }}">
                                            <x-icon :name="$row->status === 'published' ? 'close' : 'check'" class="h-4 w-4" />
                                        </button>
                                        <button wire:click="edit({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                                title="{{ __('material.edit') }}">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})"
                                                class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0 hover:!border-danger-500 hover:text-danger-500"
                                                title="{{ __('laporan.delete_data') }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-sm text-muted">{{ __('laporan.belum_ada') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($rows->hasPages())
            <div class="border-t border-[var(--border-soft)] px-4 py-3">
                {{ $rows->links() }}
            </div>
        @endif
    </div>

    {{-- ══════════ MODAL FORM ══════════ --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
             x-data="{ open: true }" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="modal-panel w-full max-w-lg"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="translate-y-6 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500/15 text-brand-400">
                            <x-icon name="laporan" class="h-4 w-4" />
                        </span>
                        <h3 class="text-base font-bold">{{ $editId ? __('material.edit') : __('laporan.generate') }}</h3>
                    </div>
                    <button type="button" wire:click="$set('showForm', false)" class="btn btn-ghost !h-9 !w-9 !p-0">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <form wire:submit="save" class="p-6">
                    <p class="rounded-xl border border-brand-500/25 bg-brand-500/10 px-3 py-2.5 text-xs text-brand-400">
                        {{ __('laporan.auto_note') }}
                    </p>

                    <div class="mt-4 grid gap-4">
                        <div>
                            <label class="field-label" for="formTanggal">{{ __('laporan.tanggal') }} <span class="text-danger-400">*</span></label>
                            <input id="formTanggal" type="date" wire:model="formTanggal"
                                   class="input @error('formTanggal') input-error @enderror" />
                            @error('formTanggal') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label" for="formRingkasan">{{ __('laporan.ringkasan') }}</label>
                            <textarea id="formRingkasan" wire:model="formRingkasan" rows="3" class="input"
                                      placeholder="{{ __('laporan.ringkasan_placeholder') }}"></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 border-t border-[var(--border-soft)] pt-4">
                        <button type="button" wire:click="$set('showForm', false)" class="btn btn-ghost">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                            {{ __('common.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ══════════ MODAL DETAIL ══════════ --}}
    @if ($showDetail && $this->detailRow())
        @php
            $lap = $this->detailRow()['laporan'];
            $det = $this->detailRow()['detail'];
        @endphp

        <div class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-4"
             x-data="{ open: true }" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="modal-panel my-auto w-full max-w-3xl"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="translate-y-6 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500/15 text-brand-400">
                            <x-icon name="laporan" class="h-4 w-4" />
                        </span>
                        <div>
                            <h3 class="text-base font-bold">
                                {{ \Carbon\Carbon::parse($det['periode_mulai'])->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                                &ndash;
                                {{ \Carbon\Carbon::parse($det['periode_selesai'])->locale(app()->getLocale())->translatedFormat('l, d F Y') }}
                            </h3>
                        </div>
                    </div>
                    <button type="button" wire:click="$set('showDetail', false)" class="btn btn-ghost !h-9 !w-9 !p-0">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                {{-- Ringkasan angka --}}
                <div class="grid grid-cols-3 gap-3 border-b border-[var(--border-soft)] p-6">
                    @foreach ([
                        ['label' => __('laporan.total_masuk'), 'value' => $det['total_masuk'], 'color' => 'text-success-400'],
                        ['label' => __('laporan.total_keluar'), 'value' => $det['total_keluar'], 'color' => 'text-brand-400'],
                        ['label' => __('laporan.total_ng'), 'value' => $det['total_ng'], 'color' => 'text-danger-400'],
                    ] as $s)
                        <div class="rounded-2xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.6)] p-3.5 text-center">
                            <p class="text-xl font-extrabold tabular-nums {{ $s['color'] }}">{{ number_format($s['value']) }}</p>
                            <p class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-muted">{{ $s['label'] }}</p>
                        </div>
                    @endforeach
                </div>

                @if ($lap->ringkasan)
                    <div class="border-b border-[var(--border-soft)] px-6 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ __('laporan.ringkasan') }}</p>
                        <p class="mt-1.5 text-xs leading-relaxed">{{ $lap->ringkasan }}</p>
                    </div>
                @endif

                <div class="grid max-h-[38vh] gap-4 overflow-y-auto border-b border-[var(--border-soft)] p-6 md:grid-cols-3">
                    @foreach ([
                        ['title' => __('laporan.rekap_masuk'), 'rows' => $det['masuk_per_material'], 'color' => 'text-success-400'],
                        ['title' => __('laporan.rekap_keluar'), 'rows' => $det['keluar_per_material'], 'color' => 'text-brand-400'],
                    ] as $rekap)
                        <section>
                            <h4 class="mb-2 text-[10px] font-bold uppercase tracking-[0.1em] {{ $rekap['color'] }}">{{ $rekap['title'] }}</h4>
                            @forelse ($rekap['rows'] as $baris)
                                <div class="flex items-center justify-between gap-2 border-b border-[var(--border-soft)] py-2 text-xs">
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold">{{ $baris['material']->nama }}</span>
                                        <span class="block text-[10px] text-muted">{{ $baris['material']->kode }}</span>
                                    </span>
                                    <span class="shrink-0 text-right font-bold tabular-nums">
                                        {{ number_format($baris['jumlah']) }} {{ $baris['material']->satuan }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-xs text-muted">{{ __('laporan.belum_ada_transaksi') }}</p>
                            @endforelse
                        </section>
                    @endforeach

                    <section>
                        <h4 class="mb-1 text-[10px] font-bold uppercase tracking-[0.1em] text-brand-400">{{ __('laporan.rekap_stok') }}</h4>
                        <p class="mb-2 text-[10px] leading-relaxed text-muted">{{ __('laporan.stok_saat_ini') }}</p>
                        @forelse ($det['stok_material'] as $material)
                            <div class="flex items-center justify-between gap-2 border-b border-[var(--border-soft)] py-2 text-xs">
                                <span class="min-w-0">
                                    <span class="block truncate font-semibold">{{ $material->nama }}</span>
                                    <span class="block text-[10px] text-muted">{{ $material->kode }}</span>
                                </span>
                                <span class="shrink-0 text-right font-bold tabular-nums">
                                    {{ number_format($material->stok) }} {{ $material->satuan }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-muted">{{ __('laporan.belum_ada_material') }}</p>
                        @endforelse
                    </section>
                </div>

                {{-- Rincian transaksi --}}
                <div class="grid max-h-[45vh] gap-5 overflow-y-auto p-6 md:grid-cols-2">
                    <div>
                        <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.12em] text-success-400">
                            <x-icon name="masuk" class="h-4 w-4" />
                            {{ __('masuk.title') }} ({{ $det['masuk']->count() }})
                        </p>

                        @forelse ($det['masuk'] as $m)
                            <div class="mt-2.5 rounded-xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.5)] px-3 py-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="min-w-0">
                                        <span class="line-clamp-1 block text-xs font-semibold">{{ $m->material->nama }}</span>
                                        <span class="block text-[10px] text-muted">{{ $m->panacipta->nama }}</span>
                                    </span>
                                    <span class="shrink-0 text-right">
                                        <span class="block text-xs font-bold tabular-nums">{{ $m->jumlah }}</span>
                                        <span class="block font-mono text-[10px] text-brand-400">{{ $m->nomor }}</span>
                                    </span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <span class="text-[10px] text-muted">{{ $m->tanggal->format('d M Y') }}</span>
                                    @if ($m->jumlah_ng > 0)
                                        <span class="badge badge-ng !py-0 !text-[9px]">NG {{ $m->jumlah_ng }}</span>
                                    @else
                                        <span class="badge badge-ok !py-0 !text-[9px]">{{ __('kondisi.ok') }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="mt-3 text-xs text-muted">{{ __('common.no_data') }}</p>
                        @endforelse
                    </div>

                    <div>
                        <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.12em] text-brand-400">
                            <x-icon name="keluar" class="h-4 w-4" />
                            {{ __('keluar.title') }} ({{ $det['keluar']->count() }})
                        </p>

                        @forelse ($det['keluar'] as $k)
                            <div class="mt-2.5 rounded-xl border border-[var(--border-soft)] bg-[rgb(var(--surface-sunken)/0.5)] px-3 py-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="min-w-0">
                                        <span class="line-clamp-1 block text-xs font-semibold">{{ $k->material->nama }}</span>
                                        <span class="block text-[10px] text-muted">{{ $k->tujuan ?: $k->penerima ?: '—' }}</span>
                                    </span>
                                    <span class="shrink-0 text-right">
                                        <span class="block text-xs font-bold tabular-nums">{{ $k->jumlah }}</span>
                                        <span class="block font-mono text-[10px] text-brand-400">{{ $k->nomor }}</span>
                                    </span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-2">
                                    <span class="text-[10px] text-muted">{{ $k->tanggal->format('d M Y') }}</span>
                                    @if ($k->jumlah_ng > 0)
                                        <span class="badge badge-ng !py-0 !text-[9px]">NG {{ $k->jumlah_ng }}</span>
                                    @else
                                        <span class="badge badge-ok !py-0 !text-[9px]">{{ __('kondisi.ok') }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="mt-3 text-xs text-muted">{{ __('common.no_data') }}</p>
                        @endforelse
                    </div>
                </div>

                <div class="flex items-center justify-between gap-2 border-t border-[var(--border-soft)] px-6 py-4">
                    <span class="text-[11px] text-muted">
                        @if ($lap->author)
                            {{ $lap->author->name }} &middot; {{ $lap->created_at->format('d M Y H:i') }}
                        @endif
                    </span>
                    <button type="button" wire:click="$set('showDetail', false)" class="btn btn-primary !text-xs">
                        {{ __('common.close') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ══════════ MODAL HAPUS ══════════ --}}
    @if ($showDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm"
             x-data="{ open: true }" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
            <div class="modal-panel w-full max-w-sm p-6 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-danger-500/15 text-danger-400">
                    <x-icon name="warning" class="h-7 w-7" />
                </span>
                <h3 class="mt-4 text-base font-bold">{{ __('laporan.delete_confirm') }}</h3>
                <p class="mt-2 text-sm text-muted">{{ __('common.confirm') }}</p>

                <div class="mt-6 flex gap-2">
                    <button type="button" wire:click="$set('showDelete', false)" class="btn btn-ghost flex-1">
                        {{ __('common.cancel') }}
                    </button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="btn btn-danger flex-1">
                        {{ __('material.hapus') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>