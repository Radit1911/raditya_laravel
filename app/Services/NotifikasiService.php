<?php

namespace App\Services;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\Notification;
use App\Models\User;

class NotifikasiService
{
    /**
     * Kirim notifikasi ke semua user.
     */
    public static function kirim(string $type, string $title, string $message, string $severity = 'info', ?string $url = null, ?int $barangMasukId = null, ?int $barangKeluarId = null): void
    {
        $users = User::all();

        foreach ($users as $user) {
            Notification::create([
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'user_id' => $user->id,
                'barang_masuk_id' => $barangMasukId,
                'barang_keluar_id' => $barangKeluarId,
                'severity' => $severity,
                'url' => $url,
                'is_read' => false,
            ]);
        }
    }

    /**
     * Notifikasi otomatis bila barang NG terdeteksi.
     */
    public static function barangNg(BarangMasuk|BarangKeluar $barang, string $tipe): void
    {
        if (! $barang->isNg()) {
            return;
        }

        $material = $barang->material->nama ?? '-';
        $jumlahNg = (int) $barang->jumlah_ng;

        $judul = $tipe === 'masuk'
            ? __('notifikasi.new_ng').' — Barang Masuk'
            : __('notifikasi.new_ng').' — Barang Keluar';

        $pesan = sprintf(
            '%s | %s: %d pcs NG dari total %d pcs (%s). Nomor: %s',
            $barang->material->kode ?? '-',
            $material,
            $jumlahNg,
            (int) $barang->jumlah,
            $barang->tanggal->format('d M Y'),
            $barang->nomor,
        );

        $payload = [
            'type' => 'ng',
            'title' => $judul,
            'message' => $pesan,
            'severity' => 'danger',
            'url' => route($tipe === 'masuk' ? 'barang-masuk.index' : 'barang-keluar.index'),
        ];

        if ($barang instanceof BarangMasuk) {
            $payload['barang_masuk_id'] = $barang->id;
        } else {
            $payload['barang_keluar_id'] = $barang->id;
        }

        self::kirim(
            type: $payload['type'],
            title: $payload['title'],
            message: $payload['message'],
            severity: $payload['severity'],
            url: $payload['url'],
            barangMasukId: $payload['barang_masuk_id'] ?? null,
            barangKeluarId: $payload['barang_keluar_id'] ?? null,
        );
    }
}
