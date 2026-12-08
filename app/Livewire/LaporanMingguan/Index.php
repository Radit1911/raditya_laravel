<?php

namespace App\Livewire\LaporanMingguan;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\LaporanMingguan;
use App\Models\Material;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $tahun = '';

    public ?string $cari = '';

    public string $sortBy = 'periode_mulai';

    public string $sortDirection = 'desc';

    // ── Form generate ──
    public string $formTanggal = '';

    public string $formRingkasan = '';

    public bool $showForm = false;

    public ?int $editId = null;

    public ?int $detailId = null;

    public bool $showDetail = false;

    public bool $showDelete = false;

    public ?int $deleteId = null;

    public function mount(): void
    {
        $now = now();
        $this->tahun = $now->format('o');
        $this->formTanggal = $now->toDateString();
    }

    public function render()
    {
        $rows = LaporanMingguan::query()
            ->with('author')
            ->when($this->tahun, fn ($q) => $q->where('tahun', $this->tahun))
            ->when($this->cari, fn ($q) => $q->where('ringkasan', 'like', "%{$this->cari}%"))
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.laporan-mingguan.index', [
            'rows' => $rows,
            'tahunTersedia' => LaporanMingguan::query()->distinct()->orderByDesc('tahun')->pluck('tahun')->all(),
        ])->extends('layouts.app', [
            'title' => __('laporan.title'),
            'pageTitle' => __('laporan.title'),
            'pageSubtitle' => __('laporan.subtitle'),
        ]);
    }

    #[Computed]
    public function statistik(): array
    {
        $base = LaporanMingguan::query()->when($this->tahun, fn ($q) => $q->where('tahun', $this->tahun));

        return [
            'total' => (clone $base)->count(),
            'total_masuk' => (int) (clone $base)->sum('total_masuk'),
            'total_keluar' => (int) (clone $base)->sum('total_keluar'),
            'total_ng' => (int) (clone $base)->sum('total_ng'),
        ];
    }

    /**
     * Ringkasan detail untuk minggu terpilih, dihitung langsung dari transaksi.
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function detailMinggu(int $tahun, int $minggu): array
    {
        $start = $this->weekStart($tahun, $minggu);
        $end = $start->copy()->endOfWeek(Carbon::SUNDAY);

        $masuk = BarangMasuk::with(['material', 'panacipta'])
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->orderBy('tanggal')
            ->get();

        $keluar = BarangKeluar::with('material')
            ->whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])
            ->orderBy('tanggal')
            ->get();

        return [
            'periode_mulai' => $start->toDateString(),
            'periode_selesai' => $end->toDateString(),
            'masuk' => $masuk,
            'keluar' => $keluar,
            'masuk_per_material' => LaporanMingguan::rekapPerMaterial($masuk),
            'keluar_per_material' => LaporanMingguan::rekapPerMaterial($keluar),
            'stok_material' => Material::query()
                ->orderBy('nama')
                ->get(['kode', 'nama', 'satuan', 'stok', 'stok_minimum']),
            'total_masuk' => (int) $masuk->sum('jumlah'),
            'total_keluar' => (int) $keluar->sum('jumlah'),
            'total_ng' => (int) $masuk->sum('jumlah_ng') + (int) $keluar->sum('jumlah_ng'),
        ];
    }

    public function sort(string $column): void
    {
        $this->sortBy = $column;
        $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    }

    public function updated($property): void
    {
        if (in_array($property, ['tahun', 'cari'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilter(): void
    {
        $this->tahun = now()->format('o');
        $this->cari = '';
        $this->resetPage();
    }

    // ── Form ──
    public function create(): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $now = now();
        $this->resetForm();
        $this->formTanggal = $now->toDateString();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $row = LaporanMingguan::findOrFail($id);

        $this->editId = $row->id;
        $this->formTanggal = $row->periode_mulai;
        $this->formRingkasan = $row->ringkasan ?? '';

        $this->showForm = true;
    }

    public function save(): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $validated = $this->validate([
            'formTanggal' => ['required', 'date_format:Y-m-d', 'after_or_equal:2020-01-01', 'before_or_equal:2100-12-31'],
            'formRingkasan' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'formTanggal' => __('laporan.tanggal'),
        ]);

        $tanggal = Carbon::parse($validated['formTanggal']);
        $start = $tanggal->copy()->startOfWeek(Carbon::MONDAY);
        $tahun = (int) $start->format('o');
        $minggu = (int) $start->format('W');

        $hasil = LaporanMingguan::hitung($tanggal);

        // Uniqueness per tahun+minggu dijaga di level basis data, tapi tetap
        // dicegah lebih awal agar pesan errorwna ramah.
        if (LaporanMingguan::query()
            ->where('tahun', $tahun)
            ->where('minggu_ke', $minggu)
            ->when($this->editId, fn ($q) => $q->where('id', '!=', $this->editId))
            ->exists()
        ) {
            $this->addError('formTanggal', __('laporan.sudah_ada'));

            return;
        }

        $data = [
            'periode_mulai' => $hasil['periode_mulai'],
            'periode_selesai' => $hasil['periode_selesai'],
            'total_masuk' => $hasil['total_masuk'],
            'total_keluar' => $hasil['total_keluar'],
            'total_ng' => $hasil['total_ng'],
            'ringkasan' => $validated['formRingkasan'] ?? null,
        ];

        if ($this->editId) {
            LaporanMingguan::findOrFail($this->editId)->update($data + [
                'tahun' => $tahun,
                'minggu_ke' => $minggu,
            ]);
            $message = __('laporan.update_data');
        } else {
            LaporanMingguan::create($data + [
                'tahun' => $tahun,
                'minggu_ke' => $minggu,
                'status' => 'draft',
                'created_by' => Auth::id(),
            ]);
            $message = __('laporan.generate_success');
        }

        $this->showForm = false;
        $this->resetForm();
        $this->tahun = (string) $tahun;

        $this->dispatch('toast', ['title' => $message, 'severity' => 'success']);
    }

    public function togglePublish(int $id): void
    {
        if (! Auth::user()->isAdmin()) {
            return;
        }

        $row = LaporanMingguan::findOrFail($id);

        $row->update(['status' => $row->status === 'published' ? 'draft' : 'published']);

        $this->dispatch('toast', [
            'title' => $row->status === 'published' ? __('laporan.published') : __('laporan.draft'),
            'severity' => 'success',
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

        LaporanMingguan::findOrFail($this->deleteId)->delete();

        $this->showDelete = false;
        $this->deleteId = null;

        $this->dispatch('toast', ['title' => __('laporan.delete_data'), 'severity' => 'success']);
    }

    public function detail(int $id): void
    {
        $this->detailId = $id;
        $this->showDetail = true;
    }

    /**
     * @return array<string, mixed>
     */
    #[Computed]
    public function detailRow(): ?array
    {
        if (! $this->detailId) {
            return null;
        }

        $row = LaporanMingguan::with('author')->find($this->detailId);

        if (! $row) {
            return null;
        }

        return [
            'laporan' => $row,
            'detail' => $this->detailMinggu((int) $row->tahun, (int) $row->minggu_ke),
        ];
    }

    private function resetForm(): void
    {
        $this->reset(['editId', 'formTanggal', 'formRingkasan']);
        $this->resetErrorBag();
        $this->formTanggal = now()->toDateString();
    }

    /**
     * Tanggal hari Senin untuk minggu ISO tertentu.
     *
     * 4 Januari selalu berada di minggu ISO 1, sehingga dapat dijadikan
     * anchor untuk menghitung awal minggu ke-$minggu pada tahun $tahun.
     */
    private function weekStart(int $tahun, int $minggu): Carbon
    {
        return Carbon::createFromDate($tahun, 1, 4)
            ->startOfWeek(Carbon::MONDAY)
            ->addWeeks($minggu - 1);
    }
}
