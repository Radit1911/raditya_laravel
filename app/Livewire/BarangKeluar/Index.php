<?php

namespace App\Livewire\BarangKeluar;

use App\Models\BarangKeluar;
use App\Models\Material;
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

    public string $filterKondisi = '';

    public string $filterTanggal = '';

    public string $sortBy = 'tanggal';

    public string $sortDirection = 'desc';

    public ?int $editId = null;

    public string $tanggal = '';

    public ?int $materialId = null;

    public string $tujuan = '';

    public string $penerima = '';

    public string $no_surat = '';

    public string $no_so = '';

    public string $jumlah = '';

    public string $jumlah_ng = '0';

    public string $kondisi = 'OK';

    public string $status = 'pending';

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
        $rows = BarangKeluar::query()
            ->with(['material', 'author'])
            ->when($this->cari, function ($q) {
                $term = $this->cari;
                $q->where(function ($sub) use ($term) {
                    $sub->where('nomor', 'like', "%{$term}%")
                        ->orWhere('tujuan', 'like', "%{$term}%")
                        ->orWhere('penerima', 'like', "%{$term}%")
                        ->orWhere('no_surat', 'like', "%{$term}%")
                        ->orWhere('no_so', 'like', "%{$term}%")
                        ->orWhereHas('material', fn ($m) => $m->where('nama', 'like', "%{$term}%")->orWhere('kode', 'like', "%{$term}%"));
                });
            })
            ->when($this->filterKondisi, fn ($q) => $q->where('kondisi', $this->filterKondisi))
            ->when($this->filterTanggal, fn ($q) => $q->whereDate('tanggal', $this->filterTanggal))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.barang-keluar.index', [
            'rows' => $rows,
            'materials' => Material::orderBy('nama')->get(),
        ])->extends('layouts.app', [
            'title' => __('keluar.title'),
            'pageTitle' => __('keluar.title'),
            'pageSubtitle' => __('keluar.subtitle'),
        ]);
    }

    #[Computed]
    public function statistik(): array
    {
        $base = BarangKeluar::query();

        if ($this->filterTanggal) {
            $base->whereDate('tanggal', $this->filterTanggal);
        }

        return [
            'total' => (clone $base)->count(),
            'jumlah' => (int) (clone $base)->sum('jumlah'),
            'ng' => (int) (clone $base)->sum('jumlah_ng'),
        ];
    }

    public function sort(string $column): void
    {
        $this->sortBy = $column;
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    }

    public function resetFilter(): void
    {
        $this->reset(['cari', 'filterKondisi', 'filterTanggal']);
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['cari', 'filterKondisi', 'filterTanggal'], true)) {
            $this->resetPage();
        }
    }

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

        $row = BarangKeluar::findOrFail($id);

        $this->editId = $row->id;
        $this->tanggal = $row->tanggal->toDateString();
        $this->materialId = $row->material_id;
        $this->tujuan = $row->tujuan ?? '';
        $this->penerima = $row->penerima ?? '';
        $this->no_surat = $row->no_surat ?? '';
        $this->no_so = $row->no_so ?? '';
        $this->jumlah = (string) $row->jumlah;
        $this->jumlah_ng = (string) $row->jumlah_ng;
        $this->kondisi = $row->kondisi;
        $this->status = $row->status;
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
            'materialId' => ['required', 'integer', Rule::exists(Material::class, 'id')],
            'tujuan' => ['nullable', 'string', 'max:150'],
            'penerima' => ['nullable', 'string', 'max:150'],
            'no_surat' => ['nullable', 'string', 'max:100'],
            'no_so' => ['nullable', 'string', 'max:100'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'jumlah_ng' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['OK', 'NG'])],
            'status' => ['required', Rule::in(['pending', 'dikirim', 'selesai'])],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'max:4096'],
        ], [], [
            'tanggal' => __('keluar.tanggal'),
            'materialId' => __('keluar.material'),
            'jumlah' => __('keluar.jumlah'),
            'jumlah_ng' => __('keluar.jumlah_ng'),
            'kondisi' => __('keluar.kondisi'),
            'foto' => __('keluar.foto'),
        ]);

        if ((int) $validated['jumlah_ng'] > (int) $validated['jumlah']) {
            $this->addError('jumlah_ng', 'Jumlah NG tidak boleh melebihi jumlah total.');

            return;
        }

        if ((int) $validated['jumlah_ng'] > 0) {
            $validated['kondisi'] = 'NG';
        }

        $fotoPath = $this->existingFoto;
        $newFotoPath = null;
        $publicDisk = Storage::disk('public');
        try {
            $saved = DB::transaction(function () use ($validated, &$fotoPath, &$newFotoPath) {
                $material = isset($validated['materialId']) ? Material::find($validated['materialId']) : null;
                $isShipped = in_array($validated['status'], ['dikirim', 'selesai'], true);

                if (! $material && $isShipped) {
                    $this->addError('materialId', __('keluar.material_belum_tersedia'));

                    return false;
                }

                $material ??= Material::findOrFail($validated['materialId']);
                $material = Material::query()->lockForUpdate()->findOrFail($material->id);

                if ($isShipped) {
                    $stokTersedia = $material->stokTersedia($this->editId);

                    if ((int) $validated['jumlah'] > $stokTersedia) {
                        $this->addError('jumlah', __('keluar.stok_tidak_cukup', [
                            'tersedia' => $stokTersedia,
                            'satuan' => $material->satuan,
                        ]));

                        return false;
                    }
                }

                if ($this->foto) {
                    $newFotoPath = $this->foto->store('barang-keluar', 'public');
                    if (! $newFotoPath) {
                        throw new RuntimeException('Goods issue photo could not be stored.');
                    }
                    $fotoPath = $newFotoPath;
                }

                $data = [
                    'tanggal' => $validated['tanggal'],
                    'material_id' => $material->id,
                    'tujuan' => $validated['tujuan'] ?? null,
                    'penerima' => $validated['penerima'] ?? null,
                    'no_surat' => $validated['no_surat'] ?? null,
                    'no_so' => $validated['no_so'] ?? null,
                    'jumlah' => $validated['jumlah'],
                    'jumlah_ng' => $validated['jumlah_ng'],
                    'kondisi' => $validated['kondisi'],
                    'status' => $validated['status'],
                    'keterangan' => $validated['keterangan'] ?? null,
                    'foto' => $fotoPath,
                ];

                if ($this->editId) {
                    $row = BarangKeluar::findOrFail($this->editId);
                    $previousMaterial = $row->material;
                    $row->update($data);
                    if ($previousMaterial && $previousMaterial->id !== $material->id) {
                        $previousMaterial->recalculateStok();
                    }
                    $material->recalculateStok();
                    NotifikasiService::barangNg($row->refresh(), 'keluar');
                } else {
                    $data['nomor'] = BarangKeluar::generateNumber();
                    $data['created_by'] = Auth::id();
                    $row = BarangKeluar::create($data);
                    $material->recalculateStok();
                    NotifikasiService::barangNg($row, 'keluar');
                }

                return true;
            });
        } catch (\Throwable $exception) {
            if ($newFotoPath && $publicDisk->exists($newFotoPath) && ! $publicDisk->delete($newFotoPath)) {
                throw new RuntimeException('New goods issue photo could not be cleaned up after save failed.', 0, $exception);
            }

            throw $exception;
        }

        if (! $saved) {
            return;
        }

        $message = $this->editId ? __('keluar.update_data') : __('keluar.tambah_data');

        if ($this->existingFoto && $this->existingFoto !== $fotoPath && $publicDisk->exists($this->existingFoto) && ! $publicDisk->delete($this->existingFoto)) {
            throw new RuntimeException('Previous goods issue photo could not be deleted.');
        }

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

        $row = BarangKeluar::with('material')->findOrFail($this->deleteId);

        DB::transaction(function () use ($row) {
            $material = $row->material;
            $row->delete();
            $material?->recalculateStok();
        });

        $publicDisk = Storage::disk('public');
        if ($row->foto && $publicDisk->exists($row->foto) && ! $publicDisk->delete($row->foto)) {
            throw new RuntimeException('Goods issue photo could not be deleted.');
        }

        $this->showDelete = false;
        $this->deleteId = null;

        $this->dispatch('notifikasi::refresh');
        $this->dispatch('toast', ['title' => __('keluar.delete_data'), 'severity' => 'success']);
    }

    public function detail(int $id): void
    {
        $this->detailId = $id;
        $this->showDetail = true;
    }

    private function resetForm(): void
    {
        $this->reset(['editId', 'tanggal', 'materialId', 'tujuan', 'penerima', 'no_surat', 'no_so', 'jumlah', 'jumlah_ng', 'kondisi', 'status', 'keterangan', 'foto', 'existingFoto']);
        $this->resetErrorBag();
        $this->tanggal = now()->toDateString();
        $this->kondisi = 'OK';
        $this->jumlah_ng = '0';
        $this->status = 'pending';
    }
}
