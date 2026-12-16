<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;

class DocumentImageCompressor
{
    /**
     * Compress and optionally downscale an uploaded JPG/PNG/WEBP image using PHP GD.
     * Falls back cleanly to the validated original image bytes on serverless runtimes
     * where PHP's GD extension (or WebP support) is unavailable (e.g. vercel-php).
     *
     * @return array{binary: string, size_bytes: int, width: int, height: int, mime_type: string}
     */
    public function compress(UploadedFile $file, int $maxDimension = 1280, int $quality = 75): array
    {
        $realPath = $file->getRealPath();
        $rawContent = $realPath ? @file_get_contents($realPath) : false;
        if ($rawContent === false || $rawContent === '') {
            throw new RuntimeException('Gagal membaca file gambar yang diunggah.');
        }

        $detectedMime = self::detectMimeType($rawContent, $file->getMimeType());
        $canUseGd = function_exists('imagecreatefromstring')
            && function_exists('imagecreatetruecolor')
            && function_exists('imagejpeg');

        if (! $canUseGd) {
            return $this->buildFallbackResult($rawContent, $detectedMime);
        }

        $source = @imagecreatefromstring($rawContent);
        if ($source === false) {
            // Some GD builds omit WebP/HEIC decoding even though the uploaded image is valid.
            if (in_array($detectedMime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
                return $this->buildFallbackResult($rawContent, $detectedMime);
            }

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

        $canvas = @imagecreatetruecolor($targetWidth, $targetHeight);
        if ($canvas === false) {
            imagedestroy($source);

            return $this->buildFallbackResult($rawContent, $detectedMime);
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
            return $this->buildFallbackResult($rawContent, $detectedMime);
        }

        return [
            'binary' => $binary,
            'size_bytes' => strlen($binary),
            'width' => $targetWidth,
            'height' => $targetHeight,
            'mime_type' => 'image/jpeg',
        ];
    }

    /**
     * Detect image MIME type from binary magic bytes with safe fallback.
     */
    public static function detectMimeType(string $binary, ?string $fallback = null): string
    {
        if (str_starts_with($binary, "\xFF\xD8\xFF")) {
            return 'image/jpeg';
        }
        if (str_starts_with($binary, "\x89PNG\r\n\x1A\n")) {
            return 'image/png';
        }
        if (strlen($binary) >= 12 && substr($binary, 0, 4) === 'RIFF' && substr($binary, 8, 4) === 'WEBP') {
            return 'image/webp';
        }
        if (str_starts_with($binary, 'GIF87a') || str_starts_with($binary, 'GIF89a')) {
            return 'image/gif';
        }

        $normalized = strtolower(trim((string) $fallback));
        if (in_array($normalized, ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif'], true)) {
            return $normalized === 'image/jpg' ? 'image/jpeg' : $normalized;
        }

        return 'image/jpeg';
    }

    /**
     * @return array{binary: string, size_bytes: int, width: int, height: int, mime_type: string}
     */
    private function buildFallbackResult(string $rawContent, string $mimeType): array
    {
        $width = 0;
        $height = 0;
        if (function_exists('getimagesizefromstring')) {
            $info = @getimagesizefromstring($rawContent);
            if (is_array($info)) {
                $width = (int) ($info[0] ?? 0);
                $height = (int) ($info[1] ?? 0);
                if (! empty($info['mime']) && is_string($info['mime'])) {
                    $mimeType = $info['mime'];
                }
            }
        }

        return [
            'binary' => $rawContent,
            'size_bytes' => strlen($rawContent),
            'width' => $width,
            'height' => $height,
            'mime_type' => $mimeType,
        ];
    }
}
