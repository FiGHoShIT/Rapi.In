<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;

class DocumentImageCompressor
{
    /**
     * Compress and optionally downscale an uploaded JPG/PNG image using PHP GD.
     *
     * @return array{binary: string, size_bytes: int, width: int, height: int}
     */
    public function compress(UploadedFile $file, int $maxDimension = 1280, int $quality = 75): array
    {
        $rawContent = file_get_contents($file->getRealPath());
        if ($rawContent === false) {
            throw new RuntimeException('Gagal membaca file gambar yang diunggah.');
        }

        $source = @imagecreatefromstring($rawContent);
        if ($source === false) {
            throw new RuntimeException('Format gambar tidak dapat diproses.');
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);

        $targetWidth = $origWidth;
        $targetHeight = $origHeight;

        if ($origWidth > $maxDimension || $origHeight > $maxDimension) {
            if ($origWidth >= $origHeight) {
                $targetWidth = $maxDimension;
                $targetHeight = max(1, (int) round(($origHeight / $origWidth) * $maxDimension));
            } else {
                $targetHeight = $maxDimension;
                $targetWidth = max(1, (int) round(($origWidth / $origHeight) * $maxDimension));
            }
        }

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($canvas === false) {
            imagedestroy($source);
            throw new RuntimeException('Gagal membuat kanvas kompresi gambar.');
        }

        // Fill with white background so transparent PNGs flatten cleanly to JPEG.
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefill($canvas, 0, 0, $white);

        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            $origWidth,
            $origHeight
        );

        ob_start();
        imagejpeg($canvas, null, $quality);
        $binary = (string) ob_get_clean();

        imagedestroy($source);
        imagedestroy($canvas);

        if ($binary === '') {
            throw new RuntimeException('Gagal mengompresi gambar.');
        }

        return [
            'binary' => $binary,
            'size_bytes' => strlen($binary),
            'width' => $targetWidth,
            'height' => $targetHeight,
        ];
    }
}
