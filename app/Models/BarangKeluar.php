<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nomor', 'tanggal', 'material_id', 'tujuan', 'penerima', 'no_surat', 'no_so', 'jumlah', 'jumlah_ng', 'kondisi', 'status', 'foto', 'keterangan', 'created_by'])]
class BarangKeluar extends Model
{
    use HasFactory;

    protected $table = 'barang_keluar';

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isNg(): bool
    {
        return $this->kondisi === 'NG' || $this->jumlah_ng > 0;
    }

    public function jumlahOk(): int
    {
        return max(0, (int) $this->jumlah - (int) $this->jumlah_ng);
    }

    public static function generateNumber(): string
    {
        $prefix = 'BK-'.now()->format('Ymd');

        $last = static::where('nomor', 'like', $prefix.'%')
            ->orderByDesc('nomor')
            ->value('nomor');

        $next = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix.str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'integer',
            'jumlah_ng' => 'integer',
        ];
    }
}
