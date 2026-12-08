<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\LaporanMingguan;
use App\Models\Material;
use App\Models\Panacipta;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = now();
        $monthStart = $today->copy()->startOfMonth();

        $totalMasuk = (int) BarangMasuk::sum('jumlah');
        $totalKeluar = (int) BarangKeluar::sum('jumlah');
        $totalNg = (int) BarangMasuk::sum('jumlah_ng') + (int) BarangKeluar::sum('jumlah_ng');
        $jumlahMaterial = Material::count();

        $masukHariIni = (int) BarangMasuk::whereDate('tanggal', $today->toDateString())->sum('jumlah');
        $keluarHariIni = (int) BarangKeluar::whereDate('tanggal', $today->toDateString())->sum('jumlah');
        $ngBulanIni = (int) BarangMasuk::where('tanggal', '>=', $monthStart->toDateString())->sum('jumlah_ng')
            + (int) BarangKeluar::where('tanggal', '>=', $monthStart->toDateString())->sum('jumlah_ng');

        // Tren 14 hari terakhir untuk grafik.
        $trenMasuk = $this->trenHarian(BarangMasuk::class, 14);
        $trenKeluar = $this->trenHarian(BarangKeluar::class, 14);

        $distribusiPanacipta = Panacipta::withSum('barangMasuk as total_masuk', 'jumlah')
            ->orderByDesc('total_masuk')
            ->limit(6)
            ->get(['id', 'nama', 'kode', 'total_masuk']);

        $kondisi = [
            'ok' => (int) BarangMasuk::where('kondisi', 'OK')->count() + (int) BarangKeluar::where('kondisi', 'OK')->count(),
            'ng' => (int) BarangMasuk::where('kondisi', 'NG')->count() + (int) BarangKeluar::where('kondisi', 'NG')->count(),
        ];

        $stokTipis = Material::query()
            ->where('stok_minimum', '>', 0)
            ->whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->limit(5)
            ->get();

        $mutuTerakhir = BarangMasuk::with(['material', 'panacipta'])
            ->where(function ($q) {
                $q->where('kondisi', 'NG')->orWhere('jumlah_ng', '>', 0);
            })
            ->latest('tanggal')
            ->limit(5)
            ->get();

        $aktivitasTerbaru = BarangMasuk::with(['material', 'panacipta', 'author'])
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn ($b) => ['tipe' => 'masuk', 'data' => $b]);

        $aktivitasKeluar = BarangKeluar::with(['material', 'author'])
            ->latest('id')
            ->limit(6)
            ->get()
            ->map(fn ($b) => ['tipe' => 'keluar', 'data' => $b]);

        $aktivitas = $aktivitasTerbaru->concat($aktivitasKeluar)
            ->sortByDesc(fn ($a) => $a['data']->created_at)
            ->take(8)
            ->values();

        $mingguIni = LaporanMingguan::hitung();

        return view('dashboard', compact(
            'totalMasuk',
            'totalKeluar',
            'totalNg',
            'jumlahMaterial',
            'masukHariIni',
            'keluarHariIni',
            'ngBulanIni',
            'trenMasuk',
            'trenKeluar',
            'distribusiPanacipta',
            'kondisi',
            'stokTipis',
            'mutuTerakhir',
            'aktivitas',
            'mingguIni'
        ));
    }

    /**
     * @return array<int, array{label: string, tanggal: string, total: int}>
     */
    private function trenHarian(string $model, int $hari): array
    {
        $start = now()->subDays($hari - 1);

        $rows = $model::where('tanggal', '>=', $start->toDateString())
            ->selectRaw('tanggal, SUM(jumlah) as total')
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $data = [];
        for ($i = 0; $i < $hari; $i++) {
            $date = $start->copy()->addDays($i);
            $data[] = [
                'label' => $date->translatedFormat('d M'),
                'tanggal' => $date->toDateString(),
                'total' => (int) ($rows[$date->toDateString()] ?? 0),
            ];
        }

        return $data;
    }
}
