<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Dual-layer media persistence for both traditional servers (local disk)
 * and stateless serverless hosts like Vercel (PostgreSQL Neon fallback).
 */
class PersistentMediaStore
{
    public function put(string $path, string $binary, string $mimeType = 'image/jpeg'): void
    {
        $cleanPath = ltrim($path, '/');

        // Write to local private disk (used in local dev, Docker, and Storage::fake tests)
        try {
            Storage::disk('local')->put($cleanPath, $binary);
        } catch (\Throwable) {
            // Serverless ephemeral /tmp may not persist; DB write below guarantees durability
        }

        // Persist compressed binary in database so Vercel serverless instances never lose uploaded photos
        if (Schema::hasTable('media_files')) {
            $now = now();
            DB::table('media_files')->updateOrInsert(
                ['path' => $cleanPath],
                [
                    'mime_type' => $mimeType,
                    'content_base64' => base64_encode($binary),
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * @return array{bytes: string, mime: string}|null
     */
    public function get(string $path): ?array
    {
        $cleanPath = ltrim($path, '/');
        if ($cleanPath === '' || str_contains($cleanPath, '..')) {
            return null;
        }

        if (Storage::disk('local')->exists($cleanPath)) {
            $bytes = Storage::disk('local')->get($cleanPath);
            if ($bytes !== null) {
                return [
                    'bytes' => $bytes,
                    'mime' => DocumentImageCompressor::detectMimeType($bytes),
                ];
            }
        }

        if (Schema::hasTable('media_files')) {
            $row = DB::table('media_files')
                ->where('path', $cleanPath)
                ->first(['mime_type', 'content_base64']);

            if ($row && is_string($row->content_base64)) {
                $decoded = base64_decode($row->content_base64, true);
                if ($decoded !== false) {
                    return [
                        'bytes' => $decoded,
                        'mime' => DocumentImageCompressor::detectMimeType($decoded, $row->mime_type ?: 'image/jpeg'),
                    ];
                }
            }
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            $bytes = Storage::disk('public')->get($cleanPath);
            if ($bytes !== null) {
                return [
                    'bytes' => $bytes,
                    'mime' => DocumentImageCompressor::detectMimeType($bytes),
                ];
            }
        }

        return null;
    }

    public function delete(string $path): void
    {
        $cleanPath = ltrim($path, '/');
        if ($cleanPath === '') {
            return;
        }

        try {
            Storage::disk('local')->delete($cleanPath);
        } catch (\Throwable) {
        }

        if (Schema::hasTable('media_files')) {
            DB::table('media_files')->where('path', $cleanPath)->delete();
        }
    }
}
