{{-- `.visible` menghentikan polling saat tab tidak aktif agar server tidak terbebani --}}
<div wire:poll.30s.visible>
    {{-- ══════════ STATISTIK ══════════ --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('masuk.jumlah').' / '.__('common.total')" :value="number_format($this->statistik()['jumlah'])" icon="masuk" color="brand" />
        <x-stat-card :label="__('masuk.title')" :value="number_format($this->statistik()['total'])" icon="clipboard" color="neon" />
        <x-stat-card :label="__('kondisi.ng')" :value="number_format($this->statistik()['ng'])" icon="warning" color="danger" />
        <x-stat-card :label="__('kondisi.ok')" :value="number_format($this->statistik()['ok'])" icon="check" color="success" />
    </div>

    {{-- ══════════ FILTER BAR ══════════ --}}
    <div class="glass mt-5 p-4">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[rgb(var(--text-muted))]">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" wire:model.live.debounce.400ms="cari" class="input !pl-10" placeholder="{{ __('common.search') }} {{ __('masuk.title') }}..." />
            </div>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                <select wire:model.live="filterPanacipta" class="input">
                    <option value="">{{ __('masuk.panacipta') }}</option>
                    @foreach ($panaciptas as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </select>

                <select wire:model.live="filterKondisi" class="input">
                    <option value="">{{ __('masuk.kondisi') }}</option>
                    <option value="OK">{{ __('kondisi.ok') }}</option>
                    <option value="NG">{{ __('kondisi.ng') }}</option>
                </select>

                <input type="date" wire:model.live="filterTanggal" class="input" />
                <button wire:click="resetFilter" class="btn btn-ghost !text-xs">{{ __('masuk.reset') }}</button>
            </div>

            @if (auth()->user()->isAdmin())
                <button wire:click="create" class="btn btn-primary whitespace-nowrap lg:ml-2">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('masuk.new') }}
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
                            <button wire:click="sort('nomor')" class="inline-flex items-center gap-1 hover:text-brand-400">
                                {{ __('masuk.nomor') }}
                                @if ($sortBy === 'nomor') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th>
                            <button wire:click="sort('tanggal')" class="inline-flex items-center gap-1 hover:text-brand-400">
                                {{ __('masuk.tanggal') }}
                                @if ($sortBy === 'tanggal') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th>{{ __('masuk.panacipta') }}</th>
                        <th>{{ __('masuk.material') }}</th>
                        <th class="text-right">{{ __('masuk.jumlah') }}</th>
                        <th class="text-center">{{ __('kondisi.ng') }}</th>
                        <th class="text-center">{{ __('masuk.kondisi') }}</th>
                        <th class="text-center">{{ __('masuk.foto') }}</th>
                        <th class="text-right">{{ __('masuk.aksi') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rows as $row)
                        <tr wire:key="bm-{{ $row->id }}">
                            <td class="font-mono text-xs font-semibold text-brand-400">{{ $row->nomor }}</td>
                            <td class="whitespace-nowrap text-xs">{{ $row->tanggal->format('d M Y') }}</td>
                            <td>
                                <p class="line-clamp-1 text-xs font-semibold">{{ $row->panacipta->nama }}</p>
                                <p class="text-[10px] text-[rgb(var(--text-muted))]">{{ $row->panacipta->kode }}</p>
                            </td>
                            <td>
                                <p class="line-clamp-1 text-xs font-semibold">{{ $row->material->nama }}</p>
                                <p class="font-mono text-[10px] text-[rgb(var(--text-muted))]">{{ $row->material->kode }}</p>
                            </td>
                            <td class="text-right">
                                <span class="text-sm font-bold tabular-nums">{{ number_format($row->jumlah) }}</span>
                                <span class="ml-1 text-[10px] text-[rgb(var(--text-muted))]">{{ $row->material->satuan }}</span>
                            </td>
                            <td class="text-center">
                                @if ($row->jumlah_ng > 0)
                                    <span class="badge badge-ng">{{ number_format($row->jumlah_ng) }}</span>
                                @else
                                    <span class="text-xs text-[rgb(var(--text-muted))]">—</span>
                                @endif
                            </td>
                            <td class="text-center"><x-kondisi-badge :kondisi="$row->kondisi" /></td>
                            <td class="text-center">
                                @if ($row->foto)
                                    <button wire:click="detail({{ $row->id }})" class="group relative inline-block h-9 w-9 overflow-hidden rounded-lg ring-1 ring-[var(--border-soft)]">
                                        <img src="{{ asset('storage/'.$row->foto) }}" alt="" class="h-full w-full object-cover transition group-hover:scale-110" loading="lazy" />
                                    </button>
                                @else
                                    <span class="text-xs text-[rgb(var(--text-muted))]">—</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button wire:click="detail({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0" title="{{ __('masuk.detail') }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </button>

                                    @if (auth()->user()->isAdmin())
                                        <button wire:click="edit({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0 hover:!text-volt-400" title="{{ __('masuk.edit') }}">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0 hover:!text-danger-400" title="{{ __('masuk.hapus') }}">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-16 text-center">
                                <x-icon name="clipboard" class="mx-auto h-10 w-10 text-[rgb(var(--text-muted))]/30" />
                                <p class="mt-3 text-sm text-[rgb(var(--text-muted))]">{{ __('common.no_data') }}</p>
                            </td>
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
             x-data x-init="$nextTick(() => $el.querySelector('[data-autofocus]')?.focus())">
            <div class="modal-panel w-full max-w-3xl" x-show="true" x-transition.opacity.duration.200ms>
                {{-- Header --}}
                <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 to-abyss-700">
                            <x-icon name="masuk" class="h-5 w-5 text-white" />
                        </span>
                        <div>
                            <h3 class="text-base font-bold">{{ $editId ? __('masuk.edit') : __('masuk.new') }}</h3>
                            <p class="text-xs text-[rgb(var(--text-muted))]">{{ __('masuk.subtitle') }}</p>
                        </div>
                    </div>
                    <button wire:click="$set('showForm', false)" class="btn btn-ghost !h-9 !w-9 !rounded-xl !p-0">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                {{-- Body --}}
                <form wire:submit="save" class="max-h-[70vh] overflow-y-auto px-5 py-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="field-label">{{ __('masuk.tanggal') }} <span class="text-danger-400">*</span></label>
                            <input type="date" wire:model="tanggal" data-autofocus class="input @error('tanggal') input-error @enderror" />
                            @error('tanggal') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label">{{ __('masuk.panacipta') }} <span class="text-danger-400">*</span></label>
                            <select wire:model="panaciptaId" required
                                    class="input @error('panaciptaId') input-error @enderror">
                                <option value="">-- Pilih Panacipta --</option>
                                @foreach ($panaciptas as $panacipta)
                                    <option value="{{ $panacipta->id }}">{{ $panacipta->kode }} - {{ $panacipta->nama }}</option>
                                @endforeach
                            </select>
                            @error('panaciptaId') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('masuk.material') }} <span class="text-danger-400">*</span></label>
                            <select wire:model="materialId" required
                                    class="input @error('materialId') input-error @enderror">
                                <option value="">-- Pilih Material --</option>
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}">{{ $material->kode }} - {{ $material->nama }}</option>
                                @endforeach
                            </select>
                            @error('materialId') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label">{{ __('masuk.no_po') }}</label>
                            <input type="text" wire:model="no_po" class="input" placeholder="PO-2026-001" />
                        </div>

                        <div>
                            <label class="field-label">{{ __('masuk.batch') }}</label>
                            <input type="text" wire:model="batch_no" class="input" placeholder="BATCH-001" />
                        </div>

                        <div>
                            <label class="field-label">{{ __('masuk.jumlah') }} <span class="text-danger-400">*</span></label>
                            <input type="number" min="1" wire:model="jumlah" class="input @error('jumlah') input-error @enderror" />
                            @error('jumlah') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label">{{ __('masuk.jumlah_ng') }} <span class="text-danger-400">*</span></label>
                            <input type="number" min="0" wire:model="jumlah_ng" class="input @error('jumlah_ng') input-error @enderror" />
                            @error('jumlah_ng') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                            @if ((int) $jumlah_ng > 0)
                                <p class="mt-1 flex items-center gap-1 text-xs font-medium text-danger-400">
                                    <x-icon name="warning" class="h-3.5 w-3.5" />
                                    {{ __('notifikasi.new_ng') }}
                                </p>
                            @endif
                        </div>

                        <div>
                            <label class="field-label">{{ __('masuk.kondisi') }} <span class="text-danger-400">*</span></label>
                            <select wire:model="kondisi" class="input">
                                <option value="OK">{{ __('kondisi.ok') }}</option>
                                <option value="NG">{{ __('kondisi.ng') }}</option>
                            </select>
                        </div>



                        @if (auth()->user()->isAdmin())
                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('masuk.foto') }}</label>
                            <div class="flex flex-wrap items-center gap-3">
                                <label class="btn btn-ghost cursor-pointer">
                                    <x-icon name="photo" class="h-4 w-4" />
                                    {{ __('masuk.upload_foto') }}
                                    <input type="file" wire:model="foto" accept="image/*" class="hidden" />
                                </label>

                                @if ($foto)
                                    <span class="flex items-center gap-2 rounded-xl border border-success-500/30 bg-success-500/10 px-3 py-2 text-xs font-medium text-success-400">
                                        <x-icon name="check" class="h-3.5 w-3.5" />
                                        {{ __('masuk.foto_terpilih') }}
                                        <button type="button" wire:click="$set('foto', null)" class="hover:text-danger-400">
                                            <x-icon name="close" class="h-3.5 w-3.5" />
                                        </button>
                                    </span>
                                @elseif ($existingFoto)
                                    <img src="{{ asset('storage/'.$existingFoto) }}" alt="" class="h-14 w-14 rounded-xl object-cover ring-1 ring-[var(--border-soft)]" />
                                @endif
                            </div>

                            @if ($foto)
                                <img src="{{ $foto->temporaryUrl() }}" alt="" class="mt-3 h-32 w-auto rounded-xl object-cover ring-1 ring-[var(--border-soft)]" />
                            @endif
                            @error('foto') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>
                        @endif

                        <div class="sm:col-span-2">
                            <label class="field-label">{{ __('masuk.keterangan') }}</label>
                            <textarea wire:model="keterangan" rows="3" class="input resize-none" placeholder="Catatan kondisi material..."></textarea>
                        </div>
                    </div>

                    {{-- Footer --}}
                    <div class="mt-6 flex items-center justify-end gap-2 border-t border-[var(--border-soft)] pt-4">
                        <button type="button" wire:click="$set('showForm', false)" class="btn btn-ghost">{{ __('masuk.batal') }}</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="save">{{ __('masuk.simpan') }}</span>
                            <span wire:loading wire:target="save">{{ __('common.loading') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- ══════════ MODAL DETAIL ══════════ --}}
    @if ($showDetail && $detailId)
        @php $detail = \App\Models\BarangMasuk::with(['panacipta', 'material', 'author'])->find($detailId); @endphp
        @if ($detail)
            <div class="fixed inset-0 z-50 flex items-end justify-center overflow-y-auto bg-slate-950/70 p-0 backdrop-blur-sm sm:items-center sm:p-4"
                 x-data x-init="$nextTick(() => $el.querySelector('[data-autofocus]')?.focus())">
                <div class="modal-panel w-full max-w-2xl" x-show="true">
                    <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-5 py-4">
                        <div>
                            <h3 class="font-mono text-base font-bold text-brand-400">{{ $detail->nomor }}</h3>
                            <p class="text-xs text-[rgb(var(--text-muted))]">{{ $detail->tanggal->format('d F Y') }}</p>
                        </div>
                        <button wire:click="$set('showDetail', false)" data-autofocus class="btn btn-ghost !h-9 !w-9 !rounded-xl !p-0">
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="max-h-[70vh] overflow-y-auto px-5 py-5">
                        @if ($detail->foto)
                            <img src="{{ asset('storage/'.$detail->foto) }}" alt="" class="mb-5 h-56 w-full rounded-2xl object-cover ring-1 ring-[var(--border-soft)]" />
                        @endif

                        <dl class="grid gap-4 sm:grid-cols-2">
                            @foreach ([
                                __('masuk.panacipta') => $detail->panacipta->nama,
                                __('masuk.material') => $detail->material->nama . ' (' . $detail->material->kode . ')',
                                __('masuk.no_po') => $detail->no_po ?: '—',
                                __('masuk.batch') => $detail->batch_no ?: '—',
                                __('masuk.jumlah') => number_format($detail->jumlah) . ' ' . $detail->material->satuan,
                                __('masuk.jumlah_ng') => number_format($detail->jumlah_ng),
                            ] as $label => $value)
                                <div>
                                    <dt class="text-[10px] font-bold uppercase tracking-wider text-[rgb(var(--text-muted))]">{{ $label }}</dt>
                                    <dd class="mt-1 text-sm font-semibold">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="mt-5 flex flex-wrap items-center gap-2">
                            <x-kondisi-badge :kondisi="$detail->kondisi" />
                        </div>

                        @if ($detail->keterangan)
                            <div class="mt-5">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-[rgb(var(--text-muted))]">{{ __('masuk.keterangan') }}</p>
                                <p class="mt-1 rounded-xl bg-[rgb(var(--surface-sunken))] p-3 text-sm leading-relaxed">{{ $detail->keterangan }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    @endif

    {{-- ══════════ MODAL DELETE ══════════ --}}
    @if ($showDelete)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 p-4 backdrop-blur-sm" x-data x-init="$nextTick(() => $el.querySelector('[data-autofocus]')?.focus())">
            <div class="modal-panel w-full max-w-sm p-6 text-center" x-show="true">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-danger-500/15 text-danger-400">
                    <x-icon name="trash" class="h-7 w-7" />
                </span>
                <h3 class="mt-4 text-base font-bold">{{ __('masuk.delete_data') }}</h3>
                <p class="mt-2 text-sm text-[rgb(var(--text-muted))]">{{ __('masuk.delete_confirm') }}</p>

                <div class="mt-6 flex gap-2">
                    <button wire:click="$set('showDelete', false)" class="btn btn-ghost flex-1">{{ __('masuk.batal') }}</button>
                    <button wire:click="delete" class="btn btn-danger flex-1" data-autofocus>{{ __('masuk.hapus') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
