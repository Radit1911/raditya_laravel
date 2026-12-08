<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

/**
 * Membuat ulang favicon.ico milik PT Surtec Kariya Indonesia.
 *
 * Ikon disusun dari nol (tanpa aset gambar) agar branding tetap konsisten
 * dengan tema "Electro": gradien biru dongker #0B1A4D -> biru brand #2579EB
 * dengan mark "S". Dijalankan ulang setiap kali palet atau mark diubah.
 *
 * Perintah: php artisan favicon:generate
 */
class GenerateFavicon extends Command
{
    protected $signature = 'favicon:generate';

    protected $description = 'Generate ulang public/favicon.ico dari palet tema Electro';

    /** Ukuran tiap frame di dalam berkas ICO. */
    private const SIZES = [16, 32, 48];

    public function handle(): int
    {
        $frames = [];

        foreach (self::SIZES as $size) {
            $frames[] = ['size' => $size, 'data' => $this->frame($size)];
        }

        $path = public_path('favicon.ico');
        file_put_contents($path, $this->ico($frames));

        $this->info('favicon.ico ditulis: '.filesize($path).' byte ('.count($frames).' frame)');

        return self::SUCCESS;
    }

    /**
     * Render satu frame PNG berukuran $size px.
     */
    private function frame(int $size): string
    {
        $im = imagecreatetruecolor($size, $size);
        imagealphablending($im, false);
        imagesavealpha($im, true);

        $clear = imagecolorallocatealpha($im, 0, 0, 0, 127);
        imagefilledrectangle($im, 0, 0, $size - 1, $size - 1, $clear);

        // Gradien diagonal: biru dongker -> biru brand.
        $dark = [11, 26, 77];
        $brand = [37, 121, 235];

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $t = ((($x / max(1, $size - 1)) + ($y / max(1, $size - 1))) / 2);

                $r = (int) round($dark[0] + ($brand[0] - $dark[0]) * $t);
                $g = (int) round($dark[1] + ($brand[1] - $dark[1]) * $t);
                $b = (int) round($dark[2] + ($brand[2] - $dark[2]) * $t);

                imagesetpixel($im, $x, $y, imagecolorallocate($im, $r, $g, $b));
            }
        }

        imagealphablending($im, true);

        $this->roundCorners($im, $size, $clear);

        // Kilau lembut di sudut kiri atas.
        imagefilledellipse(
            $im,
            (int) ($size * 0.32),
            (int) ($size * 0.26),
            (int) ($size * 0.5),
            (int) ($size * 0.5),
            imagecolorallocatealpha($im, 147, 208, 253, 95)
        );

        $this->drawMarkS($im, $size);

        ob_start();
        imagepng($im);
        $png = ob_get_clean();
        imagedestroy($im);

        return $png;
    }

    /**
     * Buat sudut persegi menjadi bulat dengan memangkas piksel di luar
     * bidang lingkaran. resolutions kecil tetap terbaca bersih.
     */
    private function roundCorners(\GdImage $im, int $size, int $clear): void
    {
        $radius = $size / 2;

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $cx = min($x, $size - 1 - $x);
                $cy = min($y, $size - 1 - $y);

                if ($cx >= $radius || $cy >= $radius) {
                    continue;
                }

                $dx = $radius - $cx;
                $dy = $radius - $cy;

                if (($dx * $dx) + ($dy * $dy) > $radius * $radius) {
                    imagesetpixel($im, $x, $y, $clear);
                }
            }
        }
    }

    /**
     * Mark "S" sebagai siluet digambar dari batang lurus, mengikuti proporsi
     * logo utama pada landing page.
     */
    private function drawMarkS(\GdImage $im, int $size): void
    {
        $ink = imagecolorallocate($im, 11, 26, 77);

        $thickness = max(2, (int) round($size * 0.11));
        $left = (int) round($size * 0.28);
        $right = (int) round($size * 0.72);
        $top = (int) round($size * 0.28);
        $bottom = (int) round($size * 0.74);
        $middle = (int) round(($top + $bottom) / 2);

        // Lengan atas-kiri dan bawah-kanan.
        imagefilledrectangle($im, $left, $top, $left + $thickness - 1, $middle, $ink);
        imagefilledrectangle($im, $right - $thickness + 1, $middle, $right, $bottom, $ink);

        // Serat atas dan bawah.
        imagefilledrectangle($im, $left, $top, $right, $top + $thickness - 1, $ink);
        imagefilledrectangle($im, $left, $bottom - $thickness + 1, $right, $bottom, $ink);

        // Batang tengah yang menghubungkan kedua lengan.
        $half = (int) floor($thickness / 2);
        imagefilledrectangle($im, $left, $middle - $half, $right, $middle + $thickness - $half - 1, $ink);
    }

    /**
     * Rakit beberapa frame PNG menjadi satu berkas ICO.
     *
     * @param  array<int, array{size: int, data: string}>  $frames
     */
    private function ico(array $frames): string
    {
        $count = count($frames);
        $offset = 6 + ($count * 16);

        $directory = '';
        $payload = '';

        foreach ($frames as $frame) {
            $dimension = $frame['size'] >= 256 ? 0 : $frame['size'];

            $directory .= pack(
                'CCCCvvVV',
                $dimension,
                $dimension,
                0, // palet: none
                0, // reserved
                1, // color planes
                32, // bits per pixel
                strlen($frame['data']),
                $offset
            );

            $payload .= $frame['data'];
            $offset += strlen($frame['data']);
        }

        return pack('vvv', 0, 1, $count).$directory.$payload;
    }
}