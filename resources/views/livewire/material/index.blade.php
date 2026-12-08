{{-- `.visible` menghentikan polling saat tab tidak aktif agar server tidak terbebani --}}
<div wire:poll.30s.visible>
    {{-- ══════════ STATISTIK ══════════ --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('material.title')" :value="number_format($this->statistik()['total'])" icon="material" color="brand" />
        <x-stat-card :label="__('stok.aman')" :value="number_format($this->statistik()['aman'])" icon="check" color="success" />
        <x-stat-card :label="__('stok.tipis')" :value="number_format($this->statistik()['tipis'])" icon="warning" color="volt" />
        <x-stat-card :label="__('stok.habis')" :value="number_format($this->statistik()['habis'])" icon="trash" color="danger" />
    </div>

    {{-- ══════════ FILTER BAR ══════════ --}}
    <div class="glass mt-5 p-4">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" wire:model.live.debounce.400ms="cari" class="input !pl-10"
                       placeholder="{{ __('common.search') }} {{ __('material.title') }}..." />
            </div>

            <div class="grid grid-cols-2 gap-2">
                <select wire:model.live="filterStatus" class="input">
                    <option value="">{{ __('common.all') }}</option>
                    <option value="aman">{{ __('stok.aman') }}</option>
                    <option value="tipis">{{ __('stok.tipis') }}</option>
                    <option value="habis">{{ __('stok.habis') }}</option>
                </select>
                <button wire:click="resetFilter" class="btn btn-ghost !text-xs">{{ __('material.reset') }}</button>
            </div>

            @if (auth()->user()->isAdmin())
                <button wire:click="create" class="btn btn-primary whitespace-nowrap lg:ml-2">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('material.new') }}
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
                            <button wire:click="sort('kode')" class="inline-flex items-center gap-1 hover:text-brand-400">
                                {{ __('material.kode') }}
                                @if ($sortBy === 'kode') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th>
                            <button wire:click="sort('nama')" class="inline-flex items-center gap-1 hover:text-brand-400">
                                {{ __('material.nama') }}
                                @if ($sortBy === 'nama') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th>{{ __('material.foto') }}</th>
                        <th>{{ __('material.spesifikasi') }}</th>
                        <th>{{ __('material.lokasi') }}</th>
                        <th class="text-right">{{ __('material.stok') }}</th>
                        <th class="text-center">{{ __('material.status') }}</th>
                        <th class="text-right">{{ __('material.aksi') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rows as $row)
                        <tr wire:key="mat-{{ $row->id }}">
                            <td class="font-mono text-xs font-semibold text-brand-400">{{ $row->kode }}</td>
                            <td>
                                <p class="line-clamp-1 text-xs font-semibold">{{ $row->nama }}</p>
                                <p class="text-[10px] text-muted">
                                    {{ $row->jenis ?: '—' }}
                                    @if ($row->merk) &middot; {{ $row->merk }} @endif
                                </p>
                            </td>
                            <td>
                                @if ($row->foto)
                                    <button type="button" wire:click="detail({{ $row->id }})"
                                            class="group block h-14 w-14 overflow-hidden rounded-xl border border-[var(--border-soft)] bg-slate-900/40 shadow-sm">
                                        <img src="{{ asset('storage/'.$row->foto) }}" alt="{{ __('material.foto') }} {{ $row->nama }}"
                                             class="h-full w-full object-cover transition group-hover:scale-110" loading="lazy" />
                                    </button>
                                @else
                                    <div class="flex h-14 w-14 items-center justify-center rounded-xl border border-dashed border-[var(--border-soft)] bg-slate-900/20 text-muted"
                                         title="{{ __('material.tanpa_foto') }}">
                                        <x-icon name="material" class="h-5 w-5 opacity-50" />
                                    </div>
                                @endif
                            </td>
                            <td class="max-w-xs">
                                <p class="line-clamp-1 text-[11px] text-muted">{{ $row->spesifikasi ?: '—' }}</p>
                                @if ($row->part_number)
                                    <p class="font-mono text-[10px] text-brand-400/80">{{ $row->part_number }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-xs">
                                {{ $row->lokasi ?: '—' }}
                                @if ($row->rak)
                                    <span class="text-[10px] text-muted">&middot; {{ $row->rak }}</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <span class="text-sm font-bold tabular-nums">{{ number_format($row->stok) }}</span>
                                <span class="ml-1 text-[10px] text-muted">{{ $row->satuan }}</span>
                            </td>
                            <td class="text-center">
                                <div class="flex flex-col items-center gap-1">
                                    <x-status-badge :status="$row->status" />
                                    <span class="badge {{ match ($row->labelStatus()) {
                                        'habis' => 'badge-ng',
                                        'tipis' => 'badge-warn',
                                        default => 'badge-ok',
                                    } }}">
                                        {{ __('stok.' . $row->labelStatus()) }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button wire:click="detail({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                            title="{{ __('material.detail') }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </button>
                                    @if (auth()->user()->isAdmin())
                                        <button wire:click="edit({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                                title="{{ __('material.edit') }}">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})"
                                                class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0 hover:!border-danger-500 hover:text-danger-500"
                                                title="{{ __('material.hapus') }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-muted">{{ __('common.no_results') }}</td>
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
        <div class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-4"
             x-data="{ open: true }" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             @click.self="$dispatch('close-modal')">
            <div class="modal-panel my-auto w-full max-w-2xl"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="translate-y-6 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500/15 text-brand-400">
                            <x-icon name="material" class="h-4 w-4" />
                        </span>
                        <h3 class="text-base font-bold">
                            {{ $editId ? __('material.edit') : __('material.new') }}
                        </h3>
                    </div>
                    <button type="button" wire:click="$set('showForm', false)" class="btn btn-ghost !h-9 !w-9 !p-0">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <form wire:submit="save" class="max-h-[70vh] overflow-y-auto p-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('material.foto') }}</label>
                            <div class="flex flex-col gap-4 rounded-2xl border border-[var(--border-soft)] bg-slate-900/20 p-4 sm:flex-row sm:items-center">
                                <div class="flex h-36 w-full shrink-0 items-center justify-center overflow-hidden rounded-xl border border-[var(--border-soft)] bg-slate-900/40 sm:w-40">
                                    @if ($foto && $foto->isPreviewable())
                                        <img src="{{ $foto->temporaryUrl() }}" alt="{{ __('material.foto') }} {{ $nama }}"
                                             class="h-full w-full object-cover" />
                                    @elseif ($existingFoto && ! $hapusFoto && ! $foto)
                                        <img src="{{ asset('storage/'.$existingFoto) }}" alt="{{ __('material.foto') }} {{ $nama }}"
                                             class="h-full w-full object-cover" />
                                    @else
                                        <div class="flex flex-col items-center gap-2 text-muted">
                                            <x-icon name="material" class="h-8 w-8 opacity-50" />
                                            <span class="text-[10px]">{{ __('material.tanpa_foto') }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <label for="foto" class="btn btn-ghost inline-flex cursor-pointer">
                                        <x-icon name="upload" class="h-4 w-4" />
                                        {{ $existingFoto && ! $hapusFoto ? __('material.ganti_foto') : __('material.pilih_foto') }}
                                        <input id="foto" type="file" wire:model="foto" accept="image/jpeg,image/png,image/webp"
                                               class="sr-only" />
                                    </label>
                                    <p class="mt-2 text-[11px] text-muted">{{ __('material.foto_hint') }}</p>
                                    <div class="mt-2 flex flex-wrap gap-3">
                                        @if ($foto)
                                            <button type="button" wire:click="clearFotoUpload" class="text-xs font-semibold text-muted hover:text-white">
                                                {{ __('common.cancel') }}
                                            </button>
                                        @elseif ($existingFoto && ! $hapusFoto)
                                            <button type="button" wire:click="deleteFoto" class="text-xs font-semibold text-danger-400 hover:text-danger-300">
                                                {{ __('material.hapus_foto') }}
                                            </button>
                                        @elseif ($hapusFoto)
                                            <span class="text-xs text-danger-400">{{ __('material.hapus_foto') }}</span>
                                        @endif
                                    </div>
                                    <div wire:loading wire:target="foto" class="mt-2 text-xs text-brand-400">
                                        {{ __('common.loading') }}
                                    </div>
                                    @error('foto') <p class="mt-2 text-xs text-danger-400">{{ $message }}</p> @enderror
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="field-label" for="kode">{{ __('material.kode') }} <span class="text-danger-400">*</span></label>
                            <input id="kode" wire:model="kode" type="text" placeholder="MAT-001"
                                   class="input @error('kode') input-error @enderror" />
                            <p class="mt-1 text-[10px] text-muted">{{ __('material.kode_manual_note') }}</p>
                            @error('kode') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label" for="nama">{{ __('material.nama') }} <span class="text-danger-400">*</span></label>
                            <input id="nama" wire:model="nama" type="text"
                                   class="input @error('nama') input-error @enderror" />
                            <p class="mt-1 text-[10px] text-muted">{{ __('material.nama_admin_note') }}</p>
                            @error('nama') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label" for="jenis">{{ __('material.jenis') }}</label>
                            <input id="jenis" wire:model="jenis" type="text" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="satuan">{{ __('material.satuan') }} <span class="text-danger-400">*</span></label>
                            <select id="satuan" wire:model="satuan" class="input">
                                @foreach (['PCS', 'SET', 'KG', 'M', 'ROLL', 'LTR', 'BOX', 'PAK'] as $s)
                                    <option value="{{ $s }}">{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('satuan') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label" for="spesifikasi">{{ __('material.spesifikasi') }}</label>
                            <textarea id="spesifikasi" wire:model="spesifikasi" rows="2" class="input"></textarea>
                        </div>

                        <div>
                            <label class="field-label" for="merk">{{ __('material.merk') }}</label>
                            <input id="merk" wire:model="merk" type="text" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="part_number">{{ __('material.part_number') }}</label>
                            <input id="part_number" wire:model="part_number" type="text" class="input font-mono" />
                        </div>

                        <div>
                            <label class="field-label" for="stok_minimum">{{ __('material.stok_minimum') }} <span class="text-danger-400">*</span></label>
                            <input id="stok_minimum" wire:model="stok_minimum" type="number" min="0" class="input @error('stok_minimum') input-error @enderror" />
                            @error('stok_minimum') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                            <p class="mt-1 text-[10px] text-muted">{{ __('material.stok_auto_note') }}</p>
                        </div>

                        <div>
                            <label class="field-label" for="status">{{ __('material.status') }}</label>
                            <select id="status" wire:model="status" class="input">
                                <option value="baik">{{ __('status.baik') }}</option>
                                <option value="rusak">{{ __('status.rusak') }}</option>
                                <option value="perbaikan">{{ __('status.perbaikan') }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="field-label" for="lokasi">{{ __('material.lokasi') }}</label>
                            <input id="lokasi" wire:model="lokasi" type="text" placeholder="Gudang Utama" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="rak">{{ __('material.rak') }}</label>
                            <input id="rak" wire:model="rak" type="text" placeholder="A-01-02" class="input" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label" for="keterangan">{{ __('material.keterangan') }}</label>
                            <textarea id="keterangan" wire:model="keterangan" rows="2" class="input"></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end gap-2 border-t border-[var(--border-soft)] pt-4">
                        <button type="button" wire:click="$set('showForm', false)" class="btn btn-ghost">
                            {{ __('common.cancel') }}
                        </button>
                        <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                            <span wire:loading.remove wire:target="save">
                                <x-icon name="check" class="h-4 w-4" />
                            </span>
                            <span wire:loading wire:target="save">{{ __('common.loading') }}</span>
                            {{ __('common.save') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ══════════ MODAL DETAIL ══════════ --}}
    @if ($showDetail && $detailId)
        @php $row = \App\Models\Material::find($detailId); @endphp
        @if ($row)
            <div class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-4"
                 x-data="{ open: true }" x-show="open" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                <div class="modal-panel my-auto w-full max-w-lg"
                     x-transition:enter="transition ease-out duration-250"
                     x-transition:enter-start="translate-y-6 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100">
                    <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-6 py-4">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500/15 text-brand-400">
                                <x-icon name="material" class="h-4 w-4" />
                            </span>
                            <div>
                                <h3 class="text-base font-bold">{{ $row->kode }}</h3>
                                <p class="text-[11px] text-muted">{{ $row->nama }}</p>
                            </div>
                        </div>
                        <button type="button" wire:click="$set('showDetail', false)" class="btn btn-ghost !h-9 !w-9 !p-0">
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="mx-6 mt-6 flex h-48 items-center justify-center overflow-hidden rounded-2xl border border-[var(--border-soft)] bg-slate-900/30">
                        @if ($row->foto)
                            <img src="{{ asset('storage/'.$row->foto) }}" alt="{{ __('material.foto') }} {{ $row->nama }}"
                                 class="h-full w-full object-contain" />
                        @else
                            <div class="flex flex-col items-center gap-2 text-muted">
                                <x-icon name="material" class="h-10 w-10 opacity-50" />
                                <span class="text-xs">{{ __('material.tanpa_foto') }}</span>
                            </div>
                        @endif
                    </div>

                    <dl class="grid gap-4 p-6 sm:grid-cols-2">
                        @foreach ([
                            __('material.kode') => $row->kode,
                            __('material.jenis') => $row->jenis ?: '—',
                            __('material.spesifikasi') => $row->spesifikasi ?: '—',
                            __('material.merk') => $row->merk ?: '—',
                            __('material.part_number') => $row->part_number ?: '—',
                            __('material.lokasi') => trim(($row->lokasi ?? '').' '.($row->rak ?? '')) ?: '—',
                            __('material.stok') => number_format($row->stok).' '.$row->satuan,
                            __('material.stok_minimum') => number_format($row->stok_minimum),
                        ] as $label => $value)
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ $label }}</dt>
                                <dd class="mt-1 text-xs font-semibold">{{ $value }}</dd>
                            </div>
                        @endforeach

                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ __('material.keterangan') }}</dt>
                            <dd class="mt-1 text-xs">{{ $row->keterangan ?: '—' }}</dd>
                        </div>
                    </dl>

                    <div class="flex items-center justify-between gap-2 border-t border-[var(--border-soft)] px-6 py-4">
                        <x-status-badge :status="$row->status" />
                        <button type="button" wire:click="$set('showDetail', false)" class="btn btn-ghost">
                            {{ __('common.close') }}
                        </button>
                    </div>
                </div>
            </div>
        @endif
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
                <h3 class="mt-4 text-base font-bold">{{ __('material.delete_confirm') }}</h3>
                <p class="mt-2 text-sm text-muted">{{ __('material.delete_warning') }}</p>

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