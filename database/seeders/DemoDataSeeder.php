<?php

namespace Database\Seeders;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\LaporanMingguan;
use App\Models\Material;
use App\Models\Panacipta;
use App\Services\NotifikasiService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $panaciptas = collect([
                [
                    'kode' => 'DEMO-PAN-001',
                    'nama' => 'DEMO - PT Sumber Logam',
                    'badan_hukum' => 'Data simulasi',
                    'kota' => 'Simulasi',
                    'provinsi' => 'Jawa Barat',
                    'kontak_person' => 'Kontak Demo',
                    'email' => 'logam@example.invalid',
                    'status' => 'aktif',
                    'keterangan' => 'Mitra contoh untuk keperluan demo.',
                ],
                [
                    'kode' => 'DEMO-PAN-002',
                    'nama' => 'DEMO - CV Teknik Jaya',
                    'badan_hukum' => 'Data simulasi',
                    'kota' => 'Simulasi',
                    'provinsi' => 'Jawa Tengah',
                    'kontak_person' => 'Kontak Demo',
                    'email' => 'teknik@example.invalid',
                    'status' => 'aktif',
                    'keterangan' => 'Mitra contoh untuk keperluan demo.',
                ],
                [
                    'kode' => 'DEMO-PAN-003',
                    'nama' => 'DEMO - Mitra Komponen',
                    'badan_hukum' => 'Data simulasi',
                    'kota' => 'Simulasi',
                    'provinsi' => 'Jawa Timur',
                    'kontak_person' => 'Kontak Demo',
                    'email' => 'komponen@example.invalid',
                    'status' => 'nonaktif',
                    'keterangan' => 'Mitra contoh nonaktif untuk keperluan demo.',
                ],
            ])->mapWithKeys(fn (array $data) => [
                $data['kode'] => Panacipta::firstOrCreate(
                    ['kode' => $data['kode']],
                    $data,
                ),
            ]);

            $materials = collect([
                [
                    'kode' => 'DEMO-MAT-001',
                    'nama' => 'DEMO - Baut Hex M8',
                    'jenis' => 'Fastener',
                    'spesifikasi' => 'M8 x 30 mm',
                    'satuan' => 'PCS',
                    'merk' => 'Demo',
                    'part_number' => 'DEMO-PN-001',
                    'stok_minimum' => 20,
                    'lokasi' => 'Gudang Demo',
                    'rak' => 'A-01',
                    'status' => 'baik',
                    'keterangan' => 'Material contoh untuk keperluan demo.',
                ],
                [
                    'kode' => 'DEMO-MAT-002',
                    'nama' => 'DEMO - Plat Baja SS400',
                    'jenis' => 'Bahan baku',
                    'spesifikasi' => 'Tebal 3 mm',
                    'satuan' => 'LBR',
                    'merk' => 'Demo',
                    'part_number' => 'DEMO-PN-002',
                    'stok_minimum' => 30,
                    'lokasi' => 'Gudang Demo',
                    'rak' => 'B-02',
                    'status' => 'baik',
                    'keterangan' => 'Material contoh dengan stok tipis untuk keperluan demo.',
                ],
                [
                    'kode' => 'DEMO-MAT-003',
                    'nama' => 'DEMO - Bearing 6205',
                    'jenis' => 'Komponen',
                    'spesifikasi' => '6205-2RS',
                    'satuan' => 'PCS',
                    'merk' => 'Demo',
                    'part_number' => 'DEMO-PN-003',
                    'stok_minimum' => 20,
                    'lokasi' => 'Gudang Demo',
                    'rak' => 'C-03',
                    'status' => 'baik',
                    'keterangan' => 'Material contoh untuk keperluan demo.',
                ],
                [
                    'kode' => 'DEMO-MAT-004',
                    'nama' => 'DEMO - Seal Karet NBR',
                    'jenis' => 'Komponen',
                    'spesifikasi' => 'Diameter 25 mm',
                    'satuan' => 'PCS',
                    'merk' => 'Demo',
                    'part_number' => 'DEMO-PN-004',
                    'stok_minimum' => 5,
                    'lokasi' => 'Gudang Demo',
                    'rak' => 'D-04',
                    'status' => 'baik',
                    'keterangan' => 'Material contoh untuk keperluan demo.',
                ],
            ])->mapWithKeys(fn (array $data) => [
                $data['kode'] => Material::firstOrCreate(
                    ['kode' => $data['kode']],
                    $data + ['stok' => 0],
                ),
            ]);

            $barangMasuk = [
                [
                    'nomor' => 'DEMO-BM-001',
                    'tanggal' => today()->subDays(11)->toDateString(),
                    'panacipta_id' => $panaciptas['DEMO-PAN-001']->id,
                    'material_id' => $materials['DEMO-MAT-001']->id,
                    'no_po' => 'DEMO-PO-001',
                    'batch_no' => 'DEMO-BATCH-001',
                    'jumlah' => 120,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'diterima',
                    'keterangan' => 'Transaksi contoh berstatus diterima.',
                ],
                [
                    'nomor' => 'DEMO-BM-002',
                    'tanggal' => today()->subDays(8)->toDateString(),
                    'panacipta_id' => $panaciptas['DEMO-PAN-002']->id,
                    'material_id' => $materials['DEMO-MAT-002']->id,
                    'no_po' => 'DEMO-PO-002',
                    'batch_no' => 'DEMO-BATCH-002',
                    'jumlah' => 50,
                    'jumlah_ng' => 2,
                    'kondisi' => 'NG',
                    'status' => 'selesai',
                    'keterangan' => 'Data NG contoh untuk demonstrasi notifikasi.',
                ],
                [
                    'nomor' => 'DEMO-BM-003',
                    'tanggal' => today()->subDays(5)->toDateString(),
                    'panacipta_id' => $panaciptas['DEMO-PAN-001']->id,
                    'material_id' => $materials['DEMO-MAT-003']->id,
                    'no_po' => 'DEMO-PO-003',
                    'batch_no' => 'DEMO-BATCH-003',
                    'jumlah' => 60,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'diterima',
                    'keterangan' => 'Transaksi contoh berstatus diterima.',
                ],
                [
                    'nomor' => 'DEMO-BM-004',
                    'tanggal' => today()->subDays(3)->toDateString(),
                    'panacipta_id' => $panaciptas['DEMO-PAN-002']->id,
                    'material_id' => $materials['DEMO-MAT-004']->id,
                    'no_po' => 'DEMO-PO-004',
                    'batch_no' => 'DEMO-BATCH-004',
                    'jumlah' => 30,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'pending',
                    'keterangan' => 'Transaksi contoh yang masih menunggu penerimaan.',
                ],
                [
                    'nomor' => 'DEMO-BM-005',
                    'tanggal' => today()->subDay()->toDateString(),
                    'panacipta_id' => $panaciptas['DEMO-PAN-003']->id,
                    'material_id' => $materials['DEMO-MAT-001']->id,
                    'no_po' => 'DEMO-PO-005',
                    'batch_no' => 'DEMO-BATCH-005',
                    'jumlah' => 60,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'selesai',
                    'keterangan' => 'Transaksi contoh terbaru.',
                ],
            ];

            foreach ($barangMasuk as $data) {
                $row = BarangMasuk::firstOrCreate(['nomor' => $data['nomor']], $data);

                if ($row->wasRecentlyCreated && $row->isNg()) {
                    NotifikasiService::barangNg($row, 'masuk');
                }
            }

            $barangKeluar = [
                [
                    'nomor' => 'DEMO-BK-001',
                    'tanggal' => today()->subDays(7)->toDateString(),
                    'material_id' => $materials['DEMO-MAT-001']->id,
                    'tujuan' => 'DEMO - Produksi A',
                    'penerima' => 'Penerima Demo',
                    'no_surat' => 'DEMO-SJ-001',
                    'no_so' => 'DEMO-SO-001',
                    'jumlah' => 40,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'selesai',
                    'keterangan' => 'Transaksi contoh berstatus selesai.',
                ],
                [
                    'nomor' => 'DEMO-BK-002',
                    'tanggal' => today()->subDays(4)->toDateString(),
                    'material_id' => $materials['DEMO-MAT-002']->id,
                    'tujuan' => 'DEMO - Produksi B',
                    'penerima' => 'Penerima Demo',
                    'no_surat' => 'DEMO-SJ-002',
                    'no_so' => 'DEMO-SO-002',
                    'jumlah' => 20,
                    'jumlah_ng' => 1,
                    'kondisi' => 'NG',
                    'status' => 'dikirim',
                    'keterangan' => 'Data NG contoh untuk demonstrasi notifikasi.',
                ],
                [
                    'nomor' => 'DEMO-BK-003',
                    'tanggal' => today()->subDays(2)->toDateString(),
                    'material_id' => $materials['DEMO-MAT-003']->id,
                    'tujuan' => 'DEMO - Produksi A',
                    'penerima' => 'Penerima Demo',
                    'no_surat' => 'DEMO-SJ-003',
                    'no_so' => 'DEMO-SO-003',
                    'jumlah' => 25,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'dikirim',
                    'keterangan' => 'Transaksi contoh berstatus dikirim.',
                ],
                [
                    'nomor' => 'DEMO-BK-004',
                    'tanggal' => today()->subDay()->toDateString(),
                    'material_id' => $materials['DEMO-MAT-004']->id,
                    'tujuan' => 'DEMO - Produksi B',
                    'penerima' => 'Penerima Demo',
                    'no_surat' => 'DEMO-SJ-004',
                    'no_so' => 'DEMO-SO-004',
                    'jumlah' => 10,
                    'jumlah_ng' => 0,
                    'kondisi' => 'OK',
                    'status' => 'pending',
                    'keterangan' => 'Transaksi contoh yang masih menunggu pengiriman.',
                ],
            ];

            foreach ($barangKeluar as $data) {
                $row = BarangKeluar::firstOrCreate(['nomor' => $data['nomor']], $data);

                if ($row->wasRecentlyCreated && $row->isNg()) {
                    NotifikasiService::barangNg($row, 'keluar');
                }
            }

            Material::query()
                ->whereIn('id', $materials->pluck('id'))
                ->each(fn (Material $material) => $material->recalculateStok());

            foreach (range(0, 2) as $weekOffset) {
                $weekStart = now()->subWeeks($weekOffset)->startOfWeek(Carbon::MONDAY);
                $summary = LaporanMingguan::hitung($weekStart);

                LaporanMingguan::firstOrCreate(
                    [
                        'tahun' => (int) $weekStart->format('o'),
                        'minggu_ke' => (int) $weekStart->format('W'),
                    ],
                    [
                        'periode_mulai' => $summary['periode_mulai'],
                        'periode_selesai' => $summary['periode_selesai'],
                        'total_masuk' => $summary['total_masuk'],
                        'total_keluar' => $summary['total_keluar'],
                        'total_ng' => $summary['total_ng'],
                        'ringkasan' => 'DATA DEMO - Rekap transaksi material untuk latihan dan presentasi.',
                        'status' => 'published',
                    ],
                );
            }
        });
    }
}
