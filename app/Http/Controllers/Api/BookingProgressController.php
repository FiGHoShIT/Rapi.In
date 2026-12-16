<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingEvidence;
use App\Services\DocumentImageCompressor;
use App\Services\PersistentMediaStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookingProgressController extends Controller
{
    public function __construct(
        private readonly DocumentImageCompressor $compressor,
        private readonly PersistentMediaStore $mediaStore
    ) {
    }

    /**
     * Upload Before and/or After evidence photos and work notes for an assigned booking.
     */
    public function storeEvidence(Request $request, Booking $booking): JsonResponse
    {
        if ((int) $booking->mitra_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak berwenang mengunggah bukti pekerjaan untuk pesanan ini.',
            ], 403);
        }

        if (in_array($booking->status, [
            Booking::STATUS_MENUNGGU_PEMBAYARAN,
            Booking::STATUS_MENCARI_MITRA,
            Booking::STATUS_DIBATALKAN,
        ], true)) {
            return response()->json([
                'message' => 'Bukti pekerjaan hanya dapat diunggah setelah pesanan diterima mitra.',
            ], 422);
        }

        $validated = $request->validate(
            [
                'before_photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
                'after_photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
                'work_notes' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'before_photo.image' => 'Foto Before harus berupa gambar.',
                'before_photo.mimes' => 'Foto Before harus berformat JPG atau PNG.',
                'before_photo.max' => 'Ukuran Foto Before maksimal 5 MB.',
                'after_photo.image' => 'Foto After harus berupa gambar.',
                'after_photo.mimes' => 'Foto After harus berformat JPG atau PNG.',
                'after_photo.max' => 'Ukuran Foto After maksimal 5 MB.',
                'work_notes.max' => 'Catatan pekerjaan maksimal 1000 karakter.',
            ]
        );

        $evidence = $this->upsertEvidence(
            $booking,
            $request->user()->id,
            $request->file('before_photo'),
            $request->file('after_photo'),
            $validated['work_notes'] ?? null,
            array_key_exists('work_notes', $validated)
        );

        $booking->load(['servicePackage', 'customer:id,name,phone', 'mitra:id,name,phone', 'evidence']);

        return response()->json([
            'message' => 'Bukti foto dan catatan pekerjaan berhasil disimpan.',
            'evidence' => $evidence,
            'booking' => $booking,
        ], $evidence->wasRecentlyCreated ? 201 : 200);
    }

    /**
     * Update booking work progress status with mandatory Before & After photo validation before completion.
     */
    public function updateProgress(Request $request, Booking $booking): JsonResponse
    {
        if ((int) $booking->mitra_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak berwenang memperbarui progres pesanan ini.',
            ], 403);
        }

        $validated = $request->validate(
            [
                'status' => [
                    'required',
                    'string',
                    Rule::in([
                        Booking::STATUS_DALAM_PERJALANAN,
                        'menuju_lokasi',
                        Booking::STATUS_DIKERJAKAN,
                        'sedang_dikerjakan',
                        Booking::STATUS_MENUNGGU_KONFIRMASI,
                        Booking::STATUS_SELESAI,
                    ]),
                ],
                'before_photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
                'after_photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
                'work_notes' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'status.required' => 'Status progres pekerjaan wajib dipilih.',
                'status.in' => 'Status progres pekerjaan tidak valid.',
                'before_photo.mimes' => 'Foto Before harus berformat JPG atau PNG.',
                'before_photo.max' => 'Ukuran Foto Before maksimal 5 MB.',
                'after_photo.mimes' => 'Foto After harus berformat JPG atau PNG.',
                'after_photo.max' => 'Ukuran Foto After maksimal 5 MB.',
            ]
        );

        $targetStatus = match ($validated['status']) {
            'menuju_lokasi' => Booking::STATUS_DALAM_PERJALANAN,
            'sedang_dikerjakan' => Booking::STATUS_DIKERJAKAN,
            Booking::STATUS_SELESAI => Booking::STATUS_MENUNGGU_KONFIRMASI,
            default => $validated['status'],
        };

        $orderRank = [
            Booking::STATUS_DITERIMA => 1,
            Booking::STATUS_DALAM_PERJALANAN => 2,
            Booking::STATUS_DIKERJAKAN => 3,
            Booking::STATUS_MENUNGGU_KONFIRMASI => 4,
            Booking::STATUS_SELESAI => 5,
        ];

        $currentRank = $orderRank[$booking->status] ?? null;
        $targetRank = $orderRank[$targetStatus] ?? null;

        if ($currentRank === null || $targetRank === null) {
            return response()->json([
                'message' => 'Status pesanan saat ini tidak mendukung pembaruan progres kerja.',
            ], 422);
        }

        if ($targetRank < $currentRank) {
            return response()->json([
                'message' => 'Progres pekerjaan tidak dapat dikembalikan ke tahap sebelumnya.',
            ], 422);
        }

        $hasUploadsOrNotes = $request->hasFile('before_photo')
            || $request->hasFile('after_photo')
            || array_key_exists('work_notes', $validated);

        if ($hasUploadsOrNotes) {
            $evidence = $this->upsertEvidence(
                $booking,
                $request->user()->id,
                $request->file('before_photo'),
                $request->file('after_photo'),
                $validated['work_notes'] ?? null,
                array_key_exists('work_notes', $validated)
            );
        } else {
            $evidence = $booking->evidence()->first();
        }

        if ($targetStatus === Booking::STATUS_MENUNGGU_KONFIRMASI) {
            $hasBefore = ! empty($evidence?->before_photo_path);
            $hasAfter = ! empty($evidence?->after_photo_path);

            if (! $hasBefore || ! $hasAfter) {
                return response()->json([
                    'message' => 'Foto Before dan Foto After wajib diunggah sebelum menyelesaikan pekerjaan.',
                    'errors' => [
                        'status' => ['Foto Before dan Foto After wajib diunggah sebelum menyelesaikan pekerjaan.'],
                        'photos' => ['Lengkapi Foto Before dan Foto After terlebih dahulu.'],
                    ],
                ], 422);
            }
        }

        $now = Carbon::now('Asia/Jakarta');
        $updates = ['status' => $targetStatus];

        if ($targetStatus === Booking::STATUS_DALAM_PERJALANAN && $booking->en_route_at === null) {
            $updates['en_route_at'] = $now;
        } elseif ($targetStatus === Booking::STATUS_DIKERJAKAN) {
            if ($booking->en_route_at === null) {
                $updates['en_route_at'] = $now;
            }
            if ($booking->started_at === null) {
                $updates['started_at'] = $now;
            }
        } elseif ($targetStatus === Booking::STATUS_MENUNGGU_KONFIRMASI) {
            if ($booking->en_route_at === null) {
                $updates['en_route_at'] = $now;
            }
            if ($booking->started_at === null) {
                $updates['started_at'] = $now;
            }
            if ($booking->mitra_finished_at === null) {
                $updates['mitra_finished_at'] = $now;
            }
            if (in_array($booking->escrow_status, [null, '', Booking::ESCROW_NONE], true)) {
                $updates['escrow_status'] = Booking::ESCROW_HELD;
            }
        }

        $booking->update($updates);
        $booking->refresh()->load(['servicePackage', 'customer:id,name,phone', 'mitra:id,name,phone', 'evidence']);

        return response()->json([
            'message' => $targetStatus === Booking::STATUS_MENUNGGU_KONFIRMASI
                ? 'Pekerjaan selesai dilaporkan. Saldo ditahan aman di Admin hingga pelanggan mengonfirmasi selesai dan memberi rating.'
                : 'Progres pekerjaan berhasil diperbarui.',
            'booking' => $booking,
            'evidence' => $booking->evidence,
        ]);
    }

    private function upsertEvidence(
        Booking $booking,
        int $mitraId,
        ?UploadedFile $beforeFile,
        ?UploadedFile $afterFile,
        ?string $workNotes,
        bool $hasWorkNotesKey
    ): BookingEvidence {
        $disk = Storage::disk('local');
        $publicDisk = Storage::disk('public');
        $now = Carbon::now('Asia/Jakarta');

        $evidence = BookingEvidence::firstOrNew(['booking_id' => $booking->id]);
        $evidence->mitra_id = $mitraId;

        if ($beforeFile) {
            if ($evidence->before_photo_path) {
                $this->mediaStore->delete($evidence->before_photo_path);
            }
            foreach ([$disk, $publicDisk] as $cleanupDisk) {
                if ($evidence->before_photo_path && $cleanupDisk->exists($evidence->before_photo_path)) {
                    $cleanupDisk->delete($evidence->before_photo_path);
                }
            }
            $compressed = $this->compressor->compress($beforeFile, 1600, 82);
            $path = sprintf('booking-evidences/%d/before_%s.jpg', $booking->id, Str::uuid());
            $this->mediaStore->put($path, $compressed['binary'], $compressed['mime_type'] ?? 'image/jpeg');
            $evidence->before_photo_path = $path;
            $evidence->before_uploaded_at = $now;
        }

        if ($afterFile) {
            if ($evidence->after_photo_path) {
                $this->mediaStore->delete($evidence->after_photo_path);
            }
            foreach ([$disk, $publicDisk] as $cleanupDisk) {
                if ($evidence->after_photo_path && $cleanupDisk->exists($evidence->after_photo_path)) {
                    $cleanupDisk->delete($evidence->after_photo_path);
                }
            }
            $compressed = $this->compressor->compress($afterFile, 1600, 82);
            $path = sprintf('booking-evidences/%d/after_%s.jpg', $booking->id, Str::uuid());
            $this->mediaStore->put($path, $compressed['binary'], $compressed['mime_type'] ?? 'image/jpeg');
            $evidence->after_photo_path = $path;
            $evidence->after_uploaded_at = $now;
        }

        if ($hasWorkNotesKey) {
            $trimmed = $workNotes !== null ? trim($workNotes) : null;
            $evidence->work_notes = $trimmed === '' ? null : $trimmed;
        }

        $evidence->save();

        return $evidence;
    }
}
