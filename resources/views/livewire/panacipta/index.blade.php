{{-- `.visible` menghentikan polling saat tab tidak aktif agar server tidak terbebani --}}
<div wire:poll.30s.visible>
    {{-- ══════════ STATISTIK ══════════ --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <x-stat-card :label="__('panacipta.title')" :value="number_format($this->statistik()['total'])" icon="panacipta" color="brand" />
        <x-stat-card :label="__('status.aktif')" :value="number_format($this->statistik()['aktif'])" icon="check" color="success" />
        <x-stat-card :label="__('status.nonaktif')" :value="number_format($this->statistik()['nonaktif'])" icon="close" color="volt" />
        <x-stat-card :label="__('panacipta.total_masuk')" :value="number_format($this->statistik()['total_masuk'])" icon="masuk" color="neon" />
    </div>

    {{-- ══════════ FILTER BAR ══════════ --}}
    <div class="glass mt-5 p-4">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-muted">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" wire:model.live.debounce.400ms="cari" class="input !pl-10"
                       placeholder="{{ __('common.search') }} {{ __('panacipta.title') }}..." />
            </div>

            <div class="grid grid-cols-2 gap-2">
                <select wire:model.live="filterStatus" class="input">
                    <option value="">{{ __('common.all') }}</option>
                    <option value="aktif">{{ __('status.aktif') }}</option>
                    <option value="nonaktif">{{ __('status.nonaktif') }}</option>
                </select>
                <button wire:click="resetFilter" class="btn btn-ghost !text-xs">{{ __('panacipta.reset') }}</button>
            </div>

            @if (auth()->user()->isAdmin())
                <button wire:click="create" class="btn btn-primary whitespace-nowrap lg:ml-2">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('panacipta.new') }}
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
                                {{ __('panacipta.kode') }}
                                @if ($sortBy === 'kode') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th>
                            <button wire:click="sort('nama')" class="inline-flex items-center gap-1 hover:text-brand-400">
                                {{ __('panacipta.nama') }}
                                @if ($sortBy === 'nama') <span class="text-brand-400">{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span> @endif
                            </button>
                        </th>
                        <th>{{ __('panacipta.kontak') }}</th>
                        <th>{{ __('panacipta.kota') }}</th>
                        <th class="text-right">{{ __('panacipta.total_masuk') }}</th>
                        <th class="text-center">{{ __('panacipta.total_ng') }}</th>
                        <th class="text-center">{{ __('panacipta.status') }}</th>
                        <th class="text-right">{{ __('panacipta.aksi') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rows as $row)
                        <tr wire:key="pnc-{{ $row->id }}">
                            <td class="font-mono text-xs font-semibold text-brand-400">{{ $row->kode }}</td>
                            <td>
                                <div class="flex items-center gap-2.5">
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-abyss-500 to-brand-700 text-[10px] font-bold text-white">
                                        {{ $row->initials() }}
                                    </span>
                                    <span class="min-w-0">
                                        <span class="line-clamp-1 block text-xs font-semibold">{{ $row->nama }}</span>
                                        <span class="block text-[10px] text-muted">{{ $row->badan_hukum ?: '—' }}</span>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <p class="line-clamp-1 text-xs">{{ $row->kontak_person ?: '—' }}</p>
                                @if ($row->telepon)
                                    <p class="text-[10px] text-muted">{{ $row->telepon }}</p>
                                @endif
                            </td>
                            <td class="text-xs">
                                {{ $row->kota ?: '—' }}
                                @if ($row->provinsi)
                                    <span class="block text-[10px] text-muted">{{ $row->provinsi }}</span>
                                @endif
                            </td>
                            <td class="text-right text-sm font-bold tabular-nums">{{ number_format($row->total_masuk ?? 0) }}</td>
                            <td class="text-center">
                                @if (($row->total_ng ?? 0) > 0)
                                    <span class="badge badge-ng">{{ number_format($row->total_ng) }}</span>
                                @else
                                    <span class="text-xs text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center"><x-status-badge :status="$row->status" /></td>
                            <td class="text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <button wire:click="detail({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                            title="{{ __('panacipta.detail') }}">
                                        <x-icon name="eye" class="h-4 w-4" />
                                    </button>
                                    @if (auth()->user()->isAdmin())
                                        <button wire:click="edit({{ $row->id }})" class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0"
                                                title="{{ __('panacipta.edit') }}">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </button>
                                        <button wire:click="confirmDelete({{ $row->id }})"
                                                class="btn btn-ghost !h-8 !w-8 !rounded-lg !p-0 hover:!border-danger-500 hover:text-danger-500"
                                                title="{{ __('panacipta.hapus') }}">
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
             x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="modal-panel my-auto w-full max-w-2xl"
                 x-transition:enter="transition ease-out duration-250"
                 x-transition:enter-start="translate-y-6 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100">
                <div class="flex items-center justify-between gap-3 border-b border-[var(--border-soft)] px-6 py-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500/15 text-brand-400">
                            <x-icon name="panacipta" class="h-4 w-4" />
                        </span>
                        <h3 class="text-base font-bold">{{ $editId ? __('panacipta.edit') : __('panacipta.new') }}</h3>
                    </div>
                    <button type="button" wire:click="$set('showForm', false)" class="btn btn-ghost !h-9 !w-9 !p-0">
                        <x-icon name="close" class="h-4 w-4" />
                    </button>
                </div>

                <form wire:submit="save" class="max-h-[70vh] overflow-y-auto p-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="field-label" for="kode">{{ __('panacipta.kode') }} <span class="text-danger-400">*</span></label>
                            <input id="kode" wire:model="kode" type="text" placeholder="PNC-001"
                                   class="input @error('kode') input-error @enderror" />
                            @error('kode') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label" for="badan_hukum">{{ __('panacipta.badan_hukum') }}</label>
                            <select id="badan_hukum" wire:model="badan_hukum" class="input">
                                <option value="">—</option>
                                @foreach (['PT', 'CV', 'Tbk', 'UD', 'Koperasi', 'Perorangan'] as $bh)
                                    <option value="{{ $bh }}">{{ $bh }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label" for="nama">{{ __('panacipta.nama') }} <span class="text-danger-400">*</span></label>
                            <input id="nama" wire:model="nama" type="text"
                                   class="input @error('nama') input-error @enderror" />
                            @error('nama') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label" for="alamat">{{ __('panacipta.alamat') }}</label>
                            <textarea id="alamat" wire:model="alamat" rows="2" class="input"></textarea>
                        </div>

                        <div>
                            <label class="field-label" for="kota">{{ __('panacipta.kota') }}</label>
                            <input id="kota" wire:model="kota" type="text" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="provinsi">{{ __('panacipta.provinsi') }}</label>
                            <input id="provinsi" wire:model="provinsi" type="text" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="negara">{{ __('panacipta.negara') }} <span class="text-danger-400">*</span></label>
                            <input id="negara" wire:model="negara" type="text"
                                   class="input @error('negara') input-error @enderror" />
                            @error('negara') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label" for="status">{{ __('panacipta.status') }}</label>
                            <select id="status" wire:model="status" class="input">
                                <option value="aktif">{{ __('status.aktif') }}</option>
                                <option value="nonaktif">{{ __('status.nonaktif') }}</option>
                            </select>
                        </div>

                        <div>
                            <label class="field-label" for="kontak_person">{{ __('panacipta.kontak') }}</label>
                            <input id="kontak_person" wire:model="kontak_person" type="text" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="telepon">{{ __('panacipta.telepon') }}</label>
                            <input id="telepon" wire:model="telepon" type="text" class="input" />
                        </div>

                        <div>
                            <label class="field-label" for="email">{{ __('panacipta.email') }}</label>
                            <input id="email" wire:model="email" type="email" class="input @error('email') input-error @enderror" />
                            @error('email') <p class="mt-1 text-xs text-danger-400">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="field-label" for="npwp">{{ __('panacipta.npwp') }}</label>
                            <input id="npwp" wire:model="npwp" type="text" class="input font-mono" />
                        </div>

                        <div class="sm:col-span-2">
                            <label class="field-label" for="keterangan">{{ __('panacipta.keterangan') }}</label>
                            <textarea id="keterangan" wire:model="keterangan" rows="2" class="input"></textarea>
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
    @if ($showDetail && $detailId)
        @php $row = \App\Models\Panacipta::withCount('barangMasuk')->find($detailId); @endphp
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
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-abyss-500 to-brand-700 text-xs font-bold text-white">
                                {{ $row->initials() }}
                            </span>
                            <div class="min-w-0">
                                <h3 class="truncate text-base font-bold">{{ $row->nama }}</h3>
                                <p class="font-mono text-[11px] text-brand-400">{{ $row->kode }}</p>
                            </div>
                        </div>
                        <button type="button" wire:click="$set('showDetail', false)" class="btn btn-ghost !h-9 !w-9 !p-0">
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    <dl class="grid gap-4 p-6 sm:grid-cols-2">
                        @foreach ([
                            __('panacipta.badan_hukum') => $row->badan_hukum ?: '—',
                            __('panacipta.status') => __('status.' . $row->status),
                            __('panacipta.kontak') => $row->kontak_person ?: '—',
                            __('panacipta.telepon') => $row->telepon ?: '—',
                            __('panacipta.email') => $row->email ?: '—',
                            __('panacipta.npwp') => $row->npwp ?: '—',
                            __('panacipta.total_masuk') => number_format($row->totalMasuk()).' ('.$row->barang_masuk_count.' transaksi)',
                            __('panacipta.total_ng') => number_format($row->totalNg()),
                        ] as $label => $value)
                            <div>
                                <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ $label }}</dt>
                                <dd class="mt-1 break-words text-xs font-semibold">{{ $value }}</dd>
                            </div>
                        @endforeach

                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ __('panacipta.alamat') }}</dt>
                            <dd class="mt-1 text-xs">{{ $row->alamat ?: '—' }}</dd>
                            @if ($row->kota || $row->provinsi)
                                <dd class="text-[11px] text-muted">{{ collect([$row->kota, $row->provinsi, $row->negara])->filter()->join(', ') }}</dd>
                            @endif
                        </div>

                        <div class="sm:col-span-2">
                            <dt class="text-[10px] font-bold uppercase tracking-[0.12em] text-muted">{{ __('panacipta.keterangan') }}</dt>
                            <dd class="mt-1 text-xs">{{ $row->keterangan ?: '—' }}</dd>
                        </div>
                    </dl>

                    <div class="flex items-center justify-end gap-2 border-t border-[var(--border-soft)] px-6 py-4">
                        <a href="{{ route('barang-masuk.index') }}" class="btn btn-ghost !text-xs">
                            <x-icon name="masuk" class="h-4 w-4" />
                            {{ __('masuk.title') }}
                        </a>
                        <button type="button" wire:click="$set('showDetail', false)" class="btn btn-primary !text-xs">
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
                <h3 class="mt-4 text-base font-bold">{{ __('panacipta.delete_confirm') }}</h3>
                <p class="mt-2 text-sm text-muted">{{ __('panacipta.delete_warning') }}</p>

                <div class="mt-6 flex gap-2">
                    <button type="button" wire:click="$set('showDelete', false)" class="btn btn-ghost flex-1">
                        {{ __('common.cancel') }}
                    </button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="btn btn-danger flex-1">
                        {{ __('panacipta.hapus') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>