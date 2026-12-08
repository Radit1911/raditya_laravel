<?php

namespace App\Livewire\Material;

use App\Models\Material;
use Illuminate\Support\Facades\Auth;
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

    public string $filterStatus = '';

    public string $sortBy = 'kode';

    public string $sortDirection = 'asc';

    public ?int $editId = null;

    public string $kode = '';

    public string $nama = '';

    public string $jenis = '';

    public string $spesifikasi = '';

    public string $satuan = 'PCS';

    public string $merk = '';

    public string $part_number = '';

    public string $stok_minimum = '0';

    public string $lokasi = '';

    public string $rak = '';

    public string $status = 'baik';

    public string $keterangan = '';

    public $foto = null;

    public string $existingFoto = '';

    public bool $hapusFoto = false;

    public bool $showForm = false;

    public ?int $detailId = null;

    public bool $showDetail = false;

    public bool $showDelete = false;

    public ?int $deleteId = null;

    public function render()
    {
        $rows = Material::query()
            ->search($this->cari)
            ->when($this->filterStatus, function ($q) {
                $q->when($this->filterStatus === 'tipis', fn ($sub) => $sub->whereColumn('stok', '<=', 'stok_minimum')->where('stok_minimum', '>', 0))
                    ->when($this->filterStatus === 'habis', fn ($sub) => $sub->where('stok', '<=', 0));
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.material.index', ['rows' => $rows])
            ->extends('layouts.app', [
                'title' => __('material.title'),
                'pageTitle' => __('material.title'),
                'pageSubtitle' => __('material.subtitle'),
            ]);
    }

    #[Computed]
    public function statistik(): array
    {
        return [
            'total' => Material::count(),
            'aman' => Material::query()->where('stok_minimum', '>', 0)->whereColumn('stok', '>', 'stok_minimum')->count(),
            'tipis' => Material::query()->where('stok_minimum', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count(),
            'habis' => Material::query()->where('stok', '<=', 0)->count(),
        ];
    }

    public function sort(string $column): void
    {
        $this->sortBy = $column;
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    }

    public function resetFilter(): void
    {
        $this->reset(['cari', 'filterStatus']);
        $this->resetPage();
    }

    public function updated($property): void
    {
        if (in_array($property, ['cari', 'filterStatus'], true)) {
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

        $row = Material::findOrFail($id);

        $this->editId = $row->id;
        $this->kode = $row->kode;
        $this->nama = $row->nama;
        $this->jenis = $row->jenis ?? '';
        $this->spesifikasi = $row->spesifikasi ?? '';
        $this->satuan = $row->satuan;
        $this->merk = $row->merk ?? '';
        $this->part_number = $row->part_number ?? '';
        $this->stok_minimum = (string) $row->stok_minimum;
        $this->lokasi = $row->lokasi ?? '';
        $this->rak = $row->rak ?? '';
        $this->status = $row->status;
        $this->keterangan = $row->keterangan ?? '';
        $this->existingFoto = $row->foto ?? '';
        $this->foto = null;
        $this->hapusFoto = false;

        $this->showForm = true;
    }

    public function updatedFoto(): void
    {
        $this->hapusFoto = false;
    }

    public function clearFotoUpload(): void
    {
        $this->foto = null;
    }

    public function deleteFoto(): void
    {
        $this->foto = null;
        $this->hapusFoto = true;
    }

    public function save(): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $validated = $this->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('materials', 'kode')->ignore($this->editId)],
            'nama' => ['required', 'string', 'max:150'],
            'jenis' => ['nullable', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:20'],
            'merk' => ['nullable', 'string', 'max:100'],
            'part_number' => ['nullable', 'string', 'max:100'],
            'stok_minimum' => ['required', 'integer', 'min:0'],
            'lokasi' => ['nullable', 'string', 'max:100'],
            'rak' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['baik', 'rusak', 'perbaikan'])],
            'keterangan' => ['nullable', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'kode' => __('material.kode'),
            'nama' => __('material.nama'),
            'satuan' => __('material.satuan'),
            'stok_minimum' => __('material.stok_minimum'),
            'status' => __('material.status'),
            'foto' => __('material.foto'),
        ]);

        $validated['stok_minimum'] = (int) $validated['stok_minimum'];
        unset($validated['foto']);

        $fotoPath = $this->hapusFoto ? null : ($this->existingFoto ?: null);
        if ($this->foto) {
            $fotoPath = $this->foto->store('materials', 'public');
            if (! $fotoPath) {
                throw new RuntimeException('Material photo could not be stored.');
            }
        }

        $oldFoto = $this->existingFoto;
        $validated['foto'] = $fotoPath;
        if ($this->editId) {
            Material::findOrFail($this->editId)->update($validated);
            $message = __('material.update_data');
        } else {
            $validated['stok'] = 0;
            Material::create($validated);
            $message = __('material.tambah_data');
        }

        if ($oldFoto && $oldFoto !== $fotoPath) {
            if (! Storage::disk('public')->delete($oldFoto)) {
                throw new RuntimeException('Previous material photo could not be deleted.');
            }
        }

        $this->showForm = false;
        $this->resetForm();

        $this->dispatch('toast', ['title' => $message, 'severity' => 'success']);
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

        $material = Material::findOrFail($this->deleteId);
        $foto = $material->foto;
        $material->delete();

        if ($foto) {
            if (! Storage::disk('public')->delete($foto)) {
                throw new RuntimeException('Material photo could not be deleted.');
            }
        }

        $this->showDelete = false;
        $this->deleteId = null;

        $this->dispatch('toast', ['title' => __('material.delete_data'), 'severity' => 'success']);
    }

    public function detail(int $id): void
    {
        $this->detailId = $id;
        $this->showDetail = true;
    }

    private function resetForm(): void
    {
        $this->reset(['editId', 'kode', 'nama', 'jenis', 'spesifikasi', 'satuan', 'merk', 'part_number', 'stok_minimum', 'lokasi', 'rak', 'status', 'keterangan', 'foto', 'existingFoto', 'hapusFoto']);
        $this->resetErrorBag();
        $this->satuan = 'PCS';
        $this->stok_minimum = '0';
        $this->status = 'baik';
    }
}
