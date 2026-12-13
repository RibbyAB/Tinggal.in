<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;

class ProofImage
{
    private const MAX_SIDE = 1400;
    private const RAW_LIMIT = 1_500_000;

    /**
     * Perkecil foto bukti bayar dan ubah ke JPEG supaya muat di database.
     *
     * @return array{mime: string, data: string}|null null bila format tidak bisa diproses dan terlalu besar
     */
    public static function prepare(UploadedFile $file): ?array
    {
        $raw = (string) file_get_contents($file->getRealPath());
        $img = function_exists('imagecreatefromstring') ? @imagecreatefromstring($raw) : false;

        if ($img !== false) {
            $w = imagesx($img);
            $h = imagesy($img);
            $scale = min(1, self::MAX_SIDE / max($w, $h));
            $nw = max(1, (int) round($w * $scale));
            $nh = max(1, (int) round($h * $scale));

            $canvas = imagecreatetruecolor($nw, $nh);
            imagefill($canvas, 0, 0, imagecolorallocate($canvas, 255, 255, 255));
            imagecopyresampled($canvas, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);

            ob_start();
            imagejpeg($canvas, null, 80);
            $jpeg = (string) ob_get_clean();

            return ['mime' => 'image/jpeg', 'data' => base64_encode($jpeg)];
        }

        // Format yang tidak didukung GD (mis. HEIC): simpan apa adanya bila kecil.
        $mime = (string) $file->getMimeType();
        if (strlen($raw) <= self::RAW_LIMIT && str_starts_with($mime, 'image/') && $mime !== 'image/svg+xml') {
            return ['mime' => $mime, 'data' => base64_encode($raw)];
        }

        return null;
    }
}
