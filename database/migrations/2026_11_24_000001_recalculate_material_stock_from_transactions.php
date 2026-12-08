<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('materials')->orderBy('id')->chunkById(100, function ($materials) {
            foreach ($materials as $material) {
                $masukLayak = (int) DB::table('barang_masuk')
                    ->where('material_id', $material->id)
                    ->whereIn('status', ['diterima', 'selesai'])
                    ->sum(DB::raw('CASE WHEN jumlah > jumlah_ng THEN jumlah - jumlah_ng ELSE 0 END'));

                $keluarTerkirim = (int) DB::table('barang_keluar')
                    ->where('material_id', $material->id)
                    ->whereIn('status', ['dikirim', 'selesai'])
                    ->sum('jumlah');

                DB::table('materials')
                    ->where('id', $material->id)
                    ->update(['stok' => max(0, $masukLayak - $keluarTerkirim)]);
            }
        });
    }

    public function down(): void {}
};
