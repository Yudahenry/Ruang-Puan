<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageExifSanitizer
{
    /**
     * Alias method untuk kompatibilitas.
     */
    public static function sanitizeAndStore(UploadedFile $file, string $directory = 'bukti_penanganan'): string
    {
        $res = self::simpanDanBersihkanExif($file, $directory);
        return $res['file_path'];
    }

    /**
     * Simpan file bukti ke storage privat dan hapus metadata EXIF (GPS, kamera, dsb) jika berupa gambar.
     *
     * @param UploadedFile $file
     * @param string $directory
     * @return array [file_path, nama_asli]
     */
    public static function simpanDanBersihkanExif(UploadedFile $file, string $directory = 'bukti_penanganan'): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $namaAsli = $file->getClientOriginalName();
        $randomName = Str::random(40) . '.' . $extension;
        $targetRelativePath = trim($directory, '/') . '/' . $randomName;

        // Jika bukan gambar (misal PDF), simpan langsung ke disk privat
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            $path = $file->storeAs($directory, $randomName, 'local');
            return [
                'file_path' => $path,
                'nama_asli' => $namaAsli,
            ];
        }

        $sourcePath = $file->getRealPath();
        $cleanedBinary = null;

        // 1. Coba re-encode dengan ekstensi GD jika tersedia
        if (extension_loaded('gd')) {
            $cleanedBinary = self::reEncodeDenganGd($sourcePath, $extension);
        }

        // 2. Jika GD tidak tersedia atau gagal, gunakan pembersih EXIF biner murni
        if ($cleanedBinary === null) {
            $cleanedBinary = self::stripExifBiner($sourcePath, $extension);
        }

        if ($cleanedBinary !== null) {
            Storage::disk('local')->put($targetRelativePath, $cleanedBinary);
            $path = $targetRelativePath;
        } else {
            // Fallback penyimpanan standar jika sanitasi biner tidak berlaku
            $path = $file->storeAs($directory, $randomName, 'local');
        }

        return [
            'file_path' => $path,
            'nama_asli' => $namaAsli,
        ];
    }

    /**
     * Re-encode gambar lewat GD agar seluruh EXIF & data metadata terbuang bersih.
     */
    private static function reEncodeDenganGd(string $filePath, string $extension): ?string
    {
        try {
            $image = null;
            if (in_array($extension, ['jpg', 'jpeg'])) {
                $image = @imagecreatefromjpeg($filePath);
            } elseif ($extension === 'png') {
                $image = @imagecreatefrompng($filePath);
            } elseif ($extension === 'webp' && function_exists('imagecreatefromwebp')) {
                $image = @imagecreatefromwebp($filePath);
            }

            if (!$image) {
                return null;
            }

            ob_start();
            if (in_array($extension, ['jpg', 'jpeg'])) {
                imagejpeg($image, null, 90);
            } elseif ($extension === 'png') {
                imagealphablending($image, false);
                imagesavealpha($image, true);
                imagepng($image, null, 8);
            } elseif ($extension === 'webp' && function_exists('imagewebp')) {
                imagewebp($image, null, 90);
            }
            $data = ob_get_clean();
            imagedestroy($image);

            return $data ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Menghapus segmen APP1 (EXIF / GPS) pada berkas JPEG secara biner murni.
     */
    private static function stripExifBiner(string $filePath, string $extension): ?string
    {
        if (!in_array($extension, ['jpg', 'jpeg'])) {
            return @file_get_contents($filePath) ?: null;
        }

        $content = @file_get_contents($filePath);
        if (!$content || strlen($content) < 4) {
            return null;
        }

        // Pastikan JPEG SOI marker (0xFFD8)
        if (substr($content, 0, 2) !== "\xFF\xD8") {
            return $content;
        }

        $pos = 2;
        $len = strlen($content);
        $result = "\xFF\xD8";

        while ($pos < $len) {
            // Cari marker berikutnya
            if ($content[$pos] !== "\xFF") {
                $result .= substr($content, $pos);
                break;
            }

            $marker = ord($content[$pos + 1]);

            // Marker tanpa length (RST, SOI, EOI)
            if (($marker >= 0xD0 && $marker <= 0xD7) || $marker === 0xD8 || $marker === 0xD9 || $marker === 0x00) {
                $result .= substr($content, $pos, 2);
                $pos += 2;
                continue;
            }

            // Start of Scan (SOS): sisa data adalah compressed image stream
            if ($marker === 0xDA) {
                $result .= substr($content, $pos);
                break;
            }

            if ($pos + 3 >= $len) {
                break;
            }

            // Segment length
            $segLength = (ord($content[$pos + 2]) << 8) + ord($content[$pos + 3]);

            // 0xE1 = APP1 (Exif & XMP), 0xE2 = APP2 (kadang FlashPix), abaikan agar terhapus
            if ($marker === 0xE1 || $marker === 0xE2) {
                $pos += 2 + $segLength;
                continue;
            }

            // Pertahankan segmen lainnya
            $result .= substr($content, $pos, 2 + $segLength);
            $pos += 2 + $segLength;
        }

        return $result;
    }
}
