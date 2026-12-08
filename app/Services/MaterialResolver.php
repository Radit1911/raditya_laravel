<?php

namespace App\Services;

use App\Models\Material;
use Illuminate\Support\Str;

class MaterialResolver
{
    public static function findByName(string $name): ?Material
    {
        $name = trim($name);

        return Material::query()
            ->whereRaw('LOWER(nama) = ?', [mb_strtolower($name)])
            ->first();
    }

    public static function resolveOrCreate(string $name): Material
    {
        $material = self::findByName($name);
        if ($material) {
            return $material;
        }

        return Material::create([
            'kode' => 'AUTO-'.Str::uuid(),
            'nama' => trim($name),
        ]);
    }
}
