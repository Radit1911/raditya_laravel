<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Fillable(['kode', 'nama', 'jenis', 'spesifikasi', 'satuan', 'merk', 'part_number', 'stok', 'stok_minimum', 'lokasi', 'rak', 'status', 'keterangan', 'foto'])]
class Material extends Model
{
    use HasFactory;

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function barangKeluar(): HasMany
    {
        return $this->hasMany(BarangKeluar::class);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (blank($term)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('kode', 'like', "%{$term}%")
                ->orWhere('nama', 'like', "%{$term}%")
                ->orWhere('spesifikasi', 'like', "%{$term}%")
                ->orWhere('part_number', 'like', "%{$term}%");
        });
    }

    public function isStokTipis(): bool
    {
        return $this->stok_minimum > 0 && $this->stok <= $this->stok_minimum;
    }

    public function isHabis(): bool
    {
        return $this->stok <= 0;
    }

    public function labelStatus(): string
    {
        return $this->isHabis() ? 'habis' : ($this->isStokTipis() ? 'tipis' : 'aman');
    }

    public function stokTersedia(?int $excludeBarangKeluarId = null): int
    {
        $masukLayak = (int) $this->barangMasuk()
            ->whereIn('status', ['diterima', 'selesai'])
            ->sum(DB::raw('CASE WHEN jumlah > jumlah_ng THEN jumlah - jumlah_ng ELSE 0 END'));

        $keluarTerkirim = $this->barangKeluar()
            ->whereIn('status', ['dikirim', 'selesai']);

        if ($excludeBarangKeluarId !== null) {
            $keluarTerkirim->where('id', '!=', $excludeBarangKeluarId);
        }

        return max(0, $masukLayak - (int) $keluarTerkirim->sum('jumlah'));
    }

    /**
     * Hitung stok dari barang masuk layak pakai dan barang yang sudah dikirim.
     * Dipanggil setiap kali transaksi masuk/keluar berubah.
     */
    public function recalculateStok(): void
    {
        $this->forceFill(['stok' => $this->stokTersedia()])->save();
    }

    /**
     * Hitung ulang stok untuk seluruh material.
     */
    public static function recalculateSemua(): void
    {
        static::query()->each(fn (self $m) => $m->recalculateStok());
    }
}
