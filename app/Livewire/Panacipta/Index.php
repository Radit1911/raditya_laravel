<?php

namespace App\Livewire\Panacipta;

use App\Models\BarangMasuk;
use App\Models\Panacipta;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public ?string $cari = '';

    public string $filterStatus = '';

    public string $sortBy = 'kode';

    public string $sortDirection = 'asc';

    public ?int $editId = null;

    public string $kode = '';

    public string $nama = '';

    public string $badan_hukum = '';

    public string $alamat = '';

    public string $kota = '';

    public string $provinsi = '';

    public string $negara = 'Indonesia';

    public string $kontak_person = '';

    public string $telepon = '';

    public string $email = '';

    public string $npwp = '';

    public string $status = 'aktif';

    public string $keterangan = '';

    public bool $showForm = false;

    public ?int $detailId = null;

    public bool $showDetail = false;

    public bool $showDelete = false;

    public ?int $deleteId = null;

    public function render()
    {
        $rows = Panacipta::query()
            ->when($this->cari, function ($q) {
                $term = $this->cari;
                $q->where(function ($sub) use ($term) {
                    $sub->where('kode', 'like', "%{$term}%")
                        ->orWhere('nama', 'like', "%{$term}%")
                        ->orWhere('kontak_person', 'like', "%{$term}%")
                        ->orWhere('kota', 'like', "%{$term}%");
                });
            })
            ->when($this->filterStatus, fn ($q) => $q->where('status', $this->filterStatus))
            ->withSum('barangMasuk as total_masuk', 'jumlah')
            ->withSum('barangMasuk as total_ng', 'jumlah_ng')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.panacipta.index', ['rows' => $rows])
            ->extends('layouts.app', [
                'title' => __('panacipta.title'),
                'pageTitle' => __('panacipta.title'),
                'pageSubtitle' => __('panacipta.subtitle'),
            ]);
    }

    #[Computed]
    public function statistik(): array
    {
        return [
            'total' => Panacipta::count(),
            'aktif' => Panacipta::where('status', 'aktif')->count(),
            'nonaktif' => Panacipta::where('status', 'nonaktif')->count(),
            'total_masuk' => (int) BarangMasuk::sum('jumlah'),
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

        $row = Panacipta::findOrFail($id);

        $this->editId = $row->id;
        $this->kode = $row->kode;
        $this->nama = $row->nama;
        $this->badan_hukum = $row->badan_hukum ?? '';
        $this->alamat = $row->alamat ?? '';
        $this->kota = $row->kota ?? '';
        $this->provinsi = $row->provinsi ?? '';
        $this->negara = $row->negara ?? 'Indonesia';
        $this->kontak_person = $row->kontak_person ?? '';
        $this->telepon = $row->telepon ?? '';
        $this->email = $row->email ?? '';
        $this->npwp = $row->npwp ?? '';
        $this->status = $row->status;
        $this->keterangan = $row->keterangan ?? '';

        $this->showForm = true;
    }

    public function save(): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $validated = $this->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('panaciptas', 'kode')->ignore($this->editId)],
            'nama' => ['required', 'string', 'max:150'],
            'badan_hukum' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kota' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'negara' => ['required', 'string', 'max:100'],
            'kontak_person' => ['nullable', 'string', 'max:150'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'npwp' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'kode' => __('panacipta.kode'),
            'nama' => __('panacipta.nama'),
            'negara' => __('panacipta.negara'),
            'email' => __('panacipta.email'),
            'status' => __('panacipta.status'),
        ]);

        if ($this->editId) {
            Panacipta::findOrFail($this->editId)->update($validated);
            $message = __('panacipta.update_data');
        } else {
            Panacipta::create($validated);
            $message = __('panacipta.tambah_data');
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

        Panacipta::findOrFail($this->deleteId)->delete();

        $this->showDelete = false;
        $this->deleteId = null;

        $this->dispatch('toast', ['title' => __('panacipta.delete_data'), 'severity' => 'success']);
    }

    public function detail(int $id): void
    {
        $this->detailId = $id;
        $this->showDetail = true;
    }

    private function resetForm(): void
    {
        $this->reset(['editId', 'kode', 'nama', 'badan_hukum', 'alamat', 'kota', 'provinsi', 'negara', 'kontak_person', 'telepon', 'email', 'npwp', 'status', 'keterangan']);
        $this->resetErrorBag();
        $this->negara = 'Indonesia';
        $this->status = 'aktif';
    }
}
