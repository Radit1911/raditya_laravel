<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

#[Fillable(['tahun', 'minggu_ke', 'periode_mulai', 'periode_selesai', 'total_masuk', 'total_keluar', 'total_ng', 'ringkasan', 'status', 'created_by'])]
class LaporanMingguan extends Model
{
    use HasFactory;

    protected $table = 'laporan_mingguan';

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeForWeek($query, int $year, int $week)
    {
        return $query->where('tahun', $year)->where('minggu_ke', $week);
    }

    /**
     * @param  Collection<int, BarangMasuk|BarangKeluar>  $transaksi
     * @return Collection<int, array{material: Material, jumlah: int, jumlah_ng: int}>
     */
    public static function rekapPerMaterial(Collection $transaksi): Collection
    {
        return $transaksi
            ->groupBy('material_id')
            ->map(fn ($items) => [
                'material' => $items->first()->material,
                'jumlah' => (int) $items->sum('jumlah'),
                'jumlah_ng' => (int) $items->sum('jumlah_ng'),
            ])
            ->sortBy(fn ($item) => $item['material']->nama)
            ->values();
    }

    /**
     * Hitung ringkasan mingguan dari transaksi aktual.
     *
     * @return array{minggu_ke:int,periode_mulai:string,periode_selesai:string,total_masuk:int,total_keluar:int,total_ng:int,barang_masuk:int,barang_keluar:int}
     */
    public static function hitung(?Carbon $date = null): array
    {
        $date ??= now();
        $start = $date->copy()->startOfWeek(Carbon::MONDAY);
        $end = $date->copy()->endOfWeek(Carbon::SUNDAY);

        $masuk = BarangMasuk::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);
        $keluar = BarangKeluar::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()]);

        return [
            'minggu_ke' => (int) $date->format('W'),
            'periode_mulai' => $start->toDateString(),
            'periode_selesai' => $end->toDateString(),
            'total_masuk' => (int) (clone $masuk)->sum('jumlah'),
            'total_keluar' => (int) (clone $keluar)->sum('jumlah'),
            'total_ng' => (int) BarangMasuk::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])->sum('jumlah_ng')
                + (int) BarangKeluar::whereBetween('tanggal', [$start->toDateString(), $end->toDateString()])->sum('jumlah_ng'),
            'barang_masuk' => (clone $masuk)->count(),
            'barang_keluar' => (clone $keluar)->count(),
        ];
    }
}
