<?php

namespace App\Livewire\BarangMasuk;

use App\Models\BarangMasuk;
use App\Models\Material;
use App\Models\Panacipta;
use App\Services\NotifikasiService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use RuntimeException;

class Index extends Component
{
    use WithFileUploads, WithPagination;

    public ?string $cari = '';

    public string $filterPanacipta = '';

    public string $filterKondisi = '';

    public string $filterTanggal = '';

    public string $sortBy = 'tanggal';

    public string $sortDirection = 'desc';

    // ── Form state ──
    public ?int $editId = null;

    public string $tanggal = '';

    public ?int $panaciptaId = null;

    public ?int $materialId = null;

    public string $no_po = '';

    public string $batch_no = '';

    public string $jumlah = '';

    public string $jumlah_ng = '0';

    public string $kondisi = 'OK';

    public string $keterangan = '';

    public $foto = null;

    public string $existingFoto = '';

    public bool $showForm = false;

    public ?int $detailId = null;

    public bool $showDetail = false;

    public bool $showDelete = false;

    public ?int $deleteId = null;

    public function mount(): void
    {
        $this->tanggal = now()->toDateString();
    }

    public function render()
    {
        $rows = BarangMasuk::query()
            ->with(['panacipta', 'material', 'author'])
            ->when($this->cari, function ($q) {
                $term = $this->cari;
                $q->where(function ($sub) use ($term) {
                    $sub->where('nomor', 'like', "%{$term}%")
                        ->orWhere('no_po', 'like', "%{$term}%")
                        ->orWhere('batch_no', 'like', "%{$term}%")
                        ->orWhereHas('material', fn ($m) => $m->where('nama', 'like', "%{$term}%")->orWhere('kode', 'like', "%{$term}%"))
                        ->orWhereHas('panacipta', fn ($p) => $p->where('nama', 'like', "%{$term}%"));
                });
            })
            ->when($this->filterPanacipta, fn ($q) => $q->where('panacipta_id', $this->filterPanacipta))
            ->when($this->filterKondisi, fn ($q) => $q->where('kondisi', $this->filterKondisi))
            ->when($this->filterTanggal, fn ($q) => $q->whereDate('tanggal', $this->filterTanggal))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.barang-masuk.index', [
            'rows' => $rows,
            'panaciptas' => Panacipta::orderBy('nama')->get(),
            'materials' => Material::orderBy('nama')->get(),
        ])->extends('layouts.app', [
            'title' => __('masuk.title'),
            'pageTitle' => __('masuk.title'),
            'pageSubtitle' => __('masuk.subtitle'),
        ]);
    }

    #[Computed]
    public function statistik(): array
    {
        $base = BarangMasuk::query();

        if ($this->filterTanggal) {
            $base->whereDate('tanggal', $this->filterTanggal);
        }

        return [
            'total' => (clone $base)->count(),
            'jumlah' => (int) (clone $base)->sum('jumlah'),
            'ng' => (int) (clone $base)->sum('jumlah_ng'),
            'ok' => (clone $base)->where('kondisi', 'OK')->count(),
        ];
    }

    public function sort(string $column): void
    {
        $this->sortBy = $column;
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    }

    public function resetFilter(): void
    {
        $this->reset(['cari', 'filterPanacipta', 'filterKondisi', 'filterTanggal']);
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['cari', 'filterPanacipta', 'filterKondisi', 'filterTanggal'], true)) {
            $this->resetPage();
        }
    }

    // ── Form ──
    public function create(): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $this->resetForm();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $row = BarangMasuk::findOrFail($id);

        $this->editId = $row->id;
        $this->tanggal = $row->tanggal->toDateString();
        $this->panaciptaId = $row->panacipta_id;
        $this->materialId = $row->material_id;
        $this->no_po = $row->no_po ?? '';
        $this->batch_no = $row->batch_no ?? '';
        $this->jumlah = (string) $row->jumlah;
        $this->jumlah_ng = (string) $row->jumlah_ng;
        $this->kondisi = $row->kondisi;
        $this->keterangan = $row->keterangan ?? '';
        $this->existingFoto = $row->foto ?? '';
        $this->foto = null;

        $this->showForm = true;
    }

    public function save(): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $validated = $this->validate([
            'tanggal' => ['required', 'date'],
            'panaciptaId' => ['required', 'integer', Rule::exists(Panacipta::class, 'id')],
            'materialId' => ['required', 'integer', Rule::exists(Material::class, 'id')],
            'no_po' => ['nullable', 'string', 'max:100'],
            'batch_no' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'jumlah_ng' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['OK', 'NG'])],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'max:4096'],
        ], [], [
            'tanggal' => __('masuk.tanggal'),
            'panaciptaId' => __('masuk.panacipta'),
            'materialId' => __('masuk.material'),
            'jumlah' => __('masuk.jumlah'),
            'jumlah_ng' => __('masuk.jumlah_ng'),
            'kondisi' => __('masuk.kondisi'),
            'foto' => __('masuk.foto'),
        ]);

        if ((int) $validated['jumlah_ng'] > (int) $validated['jumlah']) {
            $this->addError('jumlah_ng', 'Jumlah NG tidak boleh melebihi jumlah total.');

            return;
        }

        // Auto-set kondisi NG bila ada jumlah_ng.
        if ((int) $validated['jumlah_ng'] > 0) {
            $validated['kondisi'] = 'NG';
        }

        $publicDisk = Storage::disk('public');
        $oldFotoPath = $this->existingFoto ?: null;
        $fotoPath = $oldFotoPath;
        $newFotoPath = null;
        if ($this->foto) {
            $newFotoPath = $this->foto->store('barang-masuk', 'public');
            if (! $newFotoPath) {
                throw new RuntimeException('Goods receipt photo could not be stored.');
            }
            $fotoPath = $newFotoPath;
        }

        try {
            DB::transaction(function () use ($validated, $fotoPath) {
                $material = Material::findOrFail($validated['materialId']);
                $panacipta = Panacipta::findOrFail($validated['panaciptaId']);
                $data = [
                    'tanggal' => $validated['tanggal'],
                    'panacipta_id' => $panacipta->id,
                    'material_id' => $material->id,
                    'no_po' => $validated['no_po'] ?? null,
                    'batch_no' => $validated['batch_no'] ?? null,
                    'jumlah' => $validated['jumlah'],
                    'jumlah_ng' => $validated['jumlah_ng'],
                    'kondisi' => $validated['kondisi'],
                    'status' => 'diterima',
                    'keterangan' => $validated['keterangan'] ?? null,
                    'foto' => $fotoPath,
                ];

                if ($this->editId) {
                    $row = BarangMasuk::findOrFail($this->editId);
                    $previousMaterial = $row->material;
                    $row->update($data);
                    if ($previousMaterial && $previousMaterial->id !== $material->id) {
                        $previousMaterial->recalculateStok();
                    }
                    $material->recalculateStok();
                    NotifikasiService::barangNg($row->refresh(), 'masuk');
                } else {
                    $data['nomor'] = BarangMasuk::generateNumber();
                    $data['created_by'] = Auth::id();
                    $row = BarangMasuk::create($data);
                    $material->recalculateStok();
                    NotifikasiService::barangNg($row, 'masuk');
                }
            });
        } catch (\Throwable $exception) {
            if ($newFotoPath && $publicDisk->exists($newFotoPath) && ! $publicDisk->delete($newFotoPath)) {
                throw new RuntimeException('New goods receipt photo could not be cleaned up after save failed.', 0, $exception);
            }

            throw $exception;
        }

        if ($oldFotoPath && $oldFotoPath !== $fotoPath && $publicDisk->exists($oldFotoPath) && ! $publicDisk->delete($oldFotoPath)) {
            throw new RuntimeException('Previous goods receipt photo could not be deleted.');
        }

        $message = $this->editId ? __('masuk.update_data') : __('masuk.tambah_data');

        $this->showForm = false;
        $this->resetForm();

        $this->dispatch('notifikasi::refresh');

        $this->dispatch('toast', [
            'title' => $message,
            'message' => $validated['kondisi'] === 'NG' ? __('notifikasi.new_ng') : '',
            'severity' => $validated['kondisi'] === 'NG' ? 'danger' : 'success',
        ]);
    }

    public function confirmDelete(int $id): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $this->deleteId = $id;
        $this->showDelete = true;
    }

    public function delete(): void
    {
        if (! Auth::user()->isAdmin() || ! $this->deleteId) {
            return;
        }

        $row = BarangMasuk::with('material')->findOrFail($this->deleteId);

        DB::transaction(function () use ($row) {
            $material = $row->material;
            $row->delete();
            $material?->recalculateStok();
        });

        $publicDisk = Storage::disk('public');
        if ($row->foto && $publicDisk->exists($row->foto) && ! $publicDisk->delete($row->foto)) {
            throw new RuntimeException('Goods receipt photo could not be deleted.');
        }

        $this->showDelete = false;
        $this->deleteId = null;

        $this->dispatch('notifikasi::refresh');
        $this->dispatch('toast', ['title' => __('masuk.delete_data'), 'severity' => 'success']);
    }

    public function detail(int $id): void
    {
        $this->detailId = $id;
        $this->showDetail = true;
    }

    private function resetForm(): void
    {
        $this->reset(['editId', 'tanggal', 'panaciptaId', 'materialId', 'no_po', 'batch_no', 'jumlah', 'jumlah_ng', 'kondisi', 'keterangan', 'foto', 'existingFoto']);
        $this->resetErrorBag();
        $this->tanggal = now()->toDateString();
        $this->kondisi = 'OK';
        $this->jumlah_ng = '0';
    }
}
