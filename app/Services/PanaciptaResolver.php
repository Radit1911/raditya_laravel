<?php

namespace App\Services;

use App\Models\Panacipta;
use Illuminate\Support\Str;

class PanaciptaResolver
{
    public static function resolveOrCreate(string $name): Panacipta
    {
        $name = trim($name);

        $panacipta = Panacipta::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($name)])
            ->first();

        if ($panacipta) {
            return $panacipta;
        }

        return Panacipta::create([
            'kode' => 'AUTO-'.Str::uuid(),
            'nama' => $name,
        ]);
    }
}
