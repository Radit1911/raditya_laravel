<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'badan_hukum', 'alamat', 'kota', 'provinsi', 'negara', 'kontak_person', 'telepon', 'email', 'npwp', 'status', 'keterangan'])]
class Panacipta extends Model
{
    use HasFactory;

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }

    public function totalMasuk(): int
    {
        return (int) $this->barangMasuk()->sum('jumlah');
    }

    public function totalNg(): int
    {
        return (int) $this->barangMasuk()->sum('jumlah_ng');
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->nama)) ?: [];

        return mb_strtoupper(mb_substr($parts[0] ?? '', 0, 2));
    }
}
