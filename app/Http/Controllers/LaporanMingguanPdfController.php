<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\LaporanMingguan;
use App\Models\Material;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class LaporanMingguanPdfController extends Controller
{
    public function __invoke(LaporanMingguan $laporan)
    {
        $mulai = Carbon::parse($laporan->periode_mulai);
        $selesai = Carbon::parse($laporan->periode_selesai);
        $laporan->load('author');
        $logoPath = public_path('surtec-logo.png');
        $logoBase64 = is_file($logoPath)
            ? 'data:image/png;base64,'.base64_encode(file_get_contents($logoPath))
            : null;

        $masuk = BarangMasuk::with(['material', 'panacipta'])
            ->whereBetween('tanggal', [$mulai->toDateString(), $selesai->toDateString()])
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $keluar = BarangKeluar::with('material')
            ->whereBetween('tanggal', [$mulai->toDateString(), $selesai->toDateString()])
            ->orderBy('tanggal')
            ->orderBy('id')
            ->get();

        $data = [
            'laporan' => $laporan,
            'masuk' => $masuk,
            'keluar' => $keluar,
            'masukPerMaterial' => LaporanMingguan::rekapPerMaterial($masuk),
            'keluarPerMaterial' => LaporanMingguan::rekapPerMaterial($keluar),
            'stokMaterial' => Material::query()
                ->orderBy('nama')
                ->get(['kode', 'nama', 'satuan', 'stok', 'stok_minimum']),
            'totalMasuk' => (int) $masuk->sum('jumlah'),
            'totalKeluar' => (int) $keluar->sum('jumlah'),
            'totalNg' => (int) $masuk->sum('jumlah_ng') + (int) $keluar->sum('jumlah_ng'),
            'mulai' => $mulai,
            'selesai' => $selesai,
            'logoBase64' => $logoBase64,
        ];

        return Pdf::loadView('pdf.laporan-mingguan', $data)
            ->setPaper('a4', 'landscape')
            ->download(sprintf(
                'laporan-mingguan-%s-sampai-%s.pdf',
                $mulai->format('Ymd'),
                $selesai->format('Ymd'),
            ));
    }
}
