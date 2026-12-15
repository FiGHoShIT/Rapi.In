<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\ServiceAddon;
use App\Services\EscrowService;
use App\Services\MitraMatchingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PartnerOrderController extends Controller
{
    public function __construct(
        private readonly EscrowService $escrow,
        private readonly MitraMatchingService $matcher
    ) {
    }
    /**
     * Update the authenticated mitra's online/offline availability status (and optional live GPS coordinates).
     */
    public function updateAvailability(Request $request): JsonResponse
    {
        $validated = $request->validate(
            [
                'is_online' => ['required', 'boolean'],
                'latitude' => ['sometimes', 'nullable', 'numeric', 'between:-90,90'],
                'longitude' => ['sometimes', 'nullable', 'numeric', 'between:-180,180'],
            ],
            [
                'is_online.required' => 'Status ketersediaan mitra wajib diisi.',
                'is_online.boolean' => 'Status ketersediaan mitra harus berupa nilai boolean.',
            ]
        );

        $user = $request->user();
        $updates = [
            'is_online' => (bool) $validated['is_online'],
        ];
        if (isset($validated['latitude'], $validated['longitude'])) {
            $updates['latitude'] = round((float) $validated['latitude'], 7);
            $updates['longitude'] = round((float) $validated['longitude'], 7);
            $updates['location_updated_at'] = Carbon::now('Asia/Jakarta');
        }

        $user->update($updates);

        return response()->json([
            'message' => $user->is_online
                ? 'Status mitra diubah menjadi Online. Anda siap menerima pesanan baru.'
                : 'Status mitra diubah menjadi Offline. Anda tidak menerima notifikasi pesanan baru.',
            'is_online' => (bool) $user->is_online,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'is_online' => (bool) $user->is_online,
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
            ],
        ]);
    }

    /**
     * List incoming available orders (only when online) and active/completed orders owned by this mitra.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->escrow->autoReleaseExpired($user->id);
        $isOnline = (bool) $user->is_online;

        $activeOrders = Booking::with(['servicePackage', 'customer:id,name,phone,avatar', 'mitraReview'])
            ->where('mitra_id', $user->id)
            ->whereIn('status', [
                Booking::STATUS_DITERIMA,
                Booking::STATUS_DALAM_PERJALANAN,
                Booking::STATUS_DIKERJAKAN,
                Booking::STATUS_MENUNGGU_KONFIRMASI,
            ])
            ->orderBy('scheduled_date')
            ->orderBy('scheduled_time')
            ->get()
            ->map(fn (Booking $b) => $this->formatOrderPayload($b))
            ->values();

        $completedOrders = Booking::with(['servicePackage', 'customer:id,name,phone,avatar', 'mitraReview', 'customerReview'])
            ->where('mitra_id', $user->id)
            ->where('status', Booking::STATUS_SELESAI)
            ->latest()
            ->limit(25)
            ->get()
            ->map(fn (Booking $b) => $this->formatOrderPayload($b))
            ->values();

        if (! $isOnline) {
            $incomingOrders = collect();
        } else {
            $rejectedIds = DB::table('booking_mitra_rejections')
                ->where('mitra_id', $user->id)
                ->pluck('booking_id');

            $mitraAvgRating = $this->matcher->averageMitraRating($user->id);

            $incomingOrders = Booking::with(['servicePackage', 'customer:id,name,phone,avatar'])
                ->whereNull('mitra_id')
                ->where('status', Booking::STATUS_MENCARI_MITRA)
                ->where(function ($query) use ($user): void {
                    $query->whereNull('preferred_mitra_id')
                        ->orWhere('preferred_mitra_id', $user->id);
                })
                ->when($rejectedIds->isNotEmpty(), function ($query) use ($rejectedIds): void {
                    $query->whereNotIn('id', $rejectedIds);
                })
                ->orderByRaw('CASE WHEN preferred_mitra_id = ? THEN 0 ELSE 1 END', [$user->id])
                ->latest()
                ->get()
                ->filter(fn (Booking $b) => $this->matcher->mitraMatchesBooking($user, $b, $mitraAvgRating))
                ->map(fn (Booking $b) => $this->formatOrderPayload($b, $user))
                ->values();
        }

        return response()->json([
            'message' => $isOnline
                ? 'Daftar pesanan tersedia untuk mitra online.'
                : 'Anda sedang Offline dan tidak menerima notifikasi pesanan baru.',
            'is_online' => $isOnline,
            'incoming_orders' => $incomingOrders,
            'active_orders' => $activeOrders,
            'completed_orders' => $completedOrders,
            'orders' => $incomingOrders,
        ]);
    }

    /**
     * Show full order details including Google Maps route & customer WhatsApp link.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $this->escrow->autoReleaseExpired($user->id);
        $booking = Booking::with(['servicePackage', 'customer:id,name,phone,avatar', 'mitra:id,name,phone,avatar', 'preferredMitra:id,name,phone,avatar', 'evidence', 'customerReview', 'mitraReview'])
            ->findOrFail($id);

        $isOwnerMitra = (int) $booking->mitra_id === (int) $user->id;
        $isOpenAvailable = $booking->mitra_id === null
            && $booking->status === Booking::STATUS_MENCARI_MITRA
            && (bool) $user->is_online
            && $this->matcher->mitraMatchesBooking($user, $booking);

        if (! $isOwnerMitra && ! $isOpenAvailable) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke detail pesanan ini atau tidak memenuhi kriteria filter pelanggan.',
            ], 403);
        }

        $payload = $this->formatOrderPayload($booking, $user);

        return response()->json([
            'order' => $payload,
            'booking' => $payload,
            'selected_addons' => $payload['selected_addons'],
            'google_maps_url' => $payload['google_maps_url'],
            'wa_link' => $payload['wa_link'],
        ]);
    }

    /**
     * Accept an open incoming order using row locking.
     */
    public function accept(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        if (! $user->is_online) {
            return response()->json([
                'message' => 'Mitra sedang berstatus Offline. Aktifkan status Online untuk menerima pesanan.',
            ], 422);
        }

        $result = DB::transaction(function () use ($user, $id): array {
            /** @var Booking|null $booking */
            $booking = Booking::where('id', $id)->lockForUpdate()->first();

            if (! $booking) {
                return ['code' => 404, 'message' => 'Pesanan tidak ditemukan.', 'booking' => null];
            }

            if ($booking->mitra_id !== null || $booking->status !== Booking::STATUS_MENCARI_MITRA) {
                return [
                    'code' => 422,
                    'message' => 'Pesanan ini sudah diambil mitra lain atau tidak lagi tersedia.',
                    'booking' => null,
                ];
            }

            if ($booking->preferred_mitra_id !== null && (int) $booking->preferred_mitra_id !== (int) $user->id) {
                return [
                    'code' => 403,
                    'message' => 'Pesanan ini dikhususkan untuk mitra favorit pilihan pelanggan.',
                    'booking' => null,
                ];
            }

            if (! $this->matcher->mitraMatchesBooking($user, $booking)) {
                return [
                    'code' => 403,
                    'message' => 'Pesanan ini hanya ditujukan untuk mitra yang memenuhi kriteria rating dan radius lokasi pelanggan.',
                    'booking' => null,
                ];
            }

            $booking->update([
                'mitra_id' => $user->id,
                'status' => Booking::STATUS_DITERIMA,
                'accepted_at' => Carbon::now('Asia/Jakarta'),
            ]);

            $booking->load(['servicePackage', 'customer:id,name,phone,avatar', 'mitra:id,name,phone,avatar']);

            return [
                'code' => 200,
                'message' => 'Pesanan berhasil diterima.',
                'booking' => $booking,
            ];
        });

        if ($result['code'] !== 200) {
            return response()->json(['message' => $result['message']], $result['code']);
        }

        $formatted = $this->formatOrderPayload($result['booking']);

        return response()->json([
            'message' => $result['message'],
            'order' => $formatted,
            'booking' => $formatted,
            'redirect_to' => '/mitra/pesanan/'.$result['booking']->id,
        ]);
    }

    /**
     * Reject an open order for this mitra only (without cancelling globally).
     */
    public function reject(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $booking = Booking::findOrFail($id);

        if ($booking->mitra_id !== null || $booking->status !== Booking::STATUS_MENCARI_MITRA) {
            return response()->json([
                'message' => 'Pesanan ini tidak dapat ditolak karena sudah diproses.',
            ], 422);
        }

        DB::table('booking_mitra_rejections')->insertOrIgnore([
            'booking_id' => $booking->id,
            'mitra_id' => $user->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        return response()->json([
            'message' => 'Pesanan berhasil ditolak.',
            'booking_id' => $booking->id,
        ]);
    }

    /**
     * Advance the status of an order assigned to the authenticated mitra.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $user = $request->user();
        $booking = Booking::with(['servicePackage', 'customer:id,name,phone', 'mitra:id,name,phone'])
            ->findOrFail($id);

        if ((int) $booking->mitra_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Anda tidak berwenang memperbarui status pesanan ini.',
            ], 403);
        }

        $validated = $request->validate(
            [
                'status' => [
                    'required',
                    'string',
                    Rule::in([
                        Booking::STATUS_DALAM_PERJALANAN,
                        Booking::STATUS_DIKERJAKAN,
                        Booking::STATUS_MENUNGGU_KONFIRMASI,
                        Booking::STATUS_SELESAI,
                    ]),
                ],
            ],
            [
                'status.required' => 'Status baru wajib diisi.',
                'status.in' => 'Status pesanan tidak valid.',
            ]
        );

        $targetStatus = $validated['status'] === Booking::STATUS_SELESAI
            ? Booking::STATUS_MENUNGGU_KONFIRMASI
            : $validated['status'];

        $expectedNext = Booking::allowedNextMitraStatus($booking->status);
        if ($expectedNext !== $targetStatus) {
            return response()->json([
                'message' => 'Transisi status pesanan tidak valid. Harus berurutan sesuai tahapan layanan.',
            ], 422);
        }

        if ($targetStatus === Booking::STATUS_MENUNGGU_KONFIRMASI) {
            $evidence = $booking->evidence()->first();
            if (empty($evidence?->before_photo_path) || empty($evidence?->after_photo_path)) {
                return response()->json([
                    'message' => 'Foto Before dan Foto After wajib diunggah sebelum menyelesaikan pekerjaan.',
                    'errors' => [
                        'status' => ['Foto Before dan Foto After wajib diunggah sebelum menyelesaikan pekerjaan.'],
                    ],
                ], 422);
            }
        }

        $now = Carbon::now('Asia/Jakarta');
        $updates = ['status' => $targetStatus];
        if ($targetStatus === Booking::STATUS_DALAM_PERJALANAN && $booking->en_route_at === null) {
            $updates['en_route_at'] = $now;
        } elseif ($targetStatus === Booking::STATUS_DIKERJAKAN && $booking->started_at === null) {
            $updates['started_at'] = $now;
        } elseif ($targetStatus === Booking::STATUS_MENUNGGU_KONFIRMASI) {
            if ($booking->mitra_finished_at === null) {
                $updates['mitra_finished_at'] = $now;
            }
            if (in_array($booking->escrow_status, [null, '', Booking::ESCROW_NONE], true)) {
                $updates['escrow_status'] = Booking::ESCROW_HELD;
            }
        }

        $booking->update($updates);

        $booking->refresh()->load(['servicePackage', 'customer:id,name,phone', 'mitra:id,name,phone', 'customerReview', 'mitraReview']);
        $formatted = $this->formatOrderPayload($booking);

        return response()->json([
            'message' => $targetStatus === Booking::STATUS_MENUNGGU_KONFIRMASI
                ? 'Pekerjaan selesai dilaporkan. Saldo ditahan aman di Admin hingga pelanggan mengonfirmasi selesai.'
                : 'Status pesanan berhasil diperbarui.',
            'order' => $formatted,
            'booking' => $formatted,
        ]);
    }

    /**
     * Format booking model with service summary, Google Maps route, and WhatsApp contact link.
     *
     * @return array<string, mixed>
     */
    private function formatOrderPayload(Booking $booking, ?\App\Models\User $viewerMitra = null): array
    {
        $addons = ! empty($booking->addon_ids)
            ? ServiceAddon::whereIn('id', $booking->addon_ids)->orderBy('id')->get(['id', 'name', 'slug', 'price'])
            : collect();

        $pkgName = $booking->servicePackage?->name ?? 'Paket Reguler';
        $addonNames = $addons->pluck('name')->implode(', ');
        $serviceSummary = sprintf('%s • %d Kamar • %d m²', $pkgName, $booking->room_count, $booking->area_sqm);
        if ($addonNames !== '') {
            $serviceSummary .= ' + '.$addonNames;
        }

        $lat = $booking->latitude;
        $lng = $booking->longitude;
        $destination = ($lat !== null && $lng !== null)
            ? sprintf('%s,%s', $lat, $lng)
            : urlencode((string) $booking->address);
        $googleMapsUrl = sprintf('https://www.google.com/maps/dir/?api=1&destination=%s', $destination);

        $rawPhone = (string) ($booking->customer?->phone ?? '');
        $digits = preg_replace('/\D+/', '', $rawPhone) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif ($digits !== '' && ! str_starts_with($digits, '62')) {
            $digits = '62'.$digits;
        }

        $customerName = $booking->customer?->name ?? 'Pelanggan';
        $greeting = rawurlencode(sprintf(
            'Halo Kak %s, saya mitra Rapi.in untuk pesanan #%s (%s).',
            $customerName,
            $booking->booking_code,
            $serviceSummary
        ));
        $waLink = $digits !== ''
            ? sprintf('https://wa.me/%s?text=%s', $digits, $greeting)
            : sprintf('https://wa.me/?text=%s', $greeting);

        $data = $booking->toArray();
        $data['selected_addons'] = $addons->values()->toArray();
        $data['service_summary'] = $serviceSummary;
        $data['google_maps_url'] = $googleMapsUrl;
        $data['wa_phone'] = $digits !== '' ? $digits : null;
        $data['wa_link'] = $waLink;
        $data['customer_avatar_url'] = $booking->customer?->avatar_url;
        $data['customer_reputation'] = $booking->customer
            ? $this->escrow->reputationSummary($booking->customer, BookingReview::DIRECTION_MITRA_TO_CUSTOMER)
            : null;
        $data['mitra_has_reviewed_customer'] = $booking->relationLoaded('mitraReview')
            ? $booking->mitraReview !== null
            : $booking->mitraReview()->exists();

        $distanceKm = ($viewerMitra !== null
            && $viewerMitra->latitude !== null
            && $viewerMitra->longitude !== null
            && $booking->latitude !== null
            && $booking->longitude !== null)
            ? $this->matcher->distanceKm(
                (float) $viewerMitra->latitude,
                (float) $viewerMitra->longitude,
                (float) $booking->latitude,
                (float) $booking->longitude
            )
            : null;
        $data['distance_km'] = $distanceKm;

        $criteriaParts = [];
        if ($booking->min_mitra_rating !== null && (float) $booking->min_mitra_rating > 0) {
            $criteriaParts[] = 'Min. ★ '.number_format((float) $booking->min_mitra_rating, 1);
        }
        if ($booking->max_mitra_distance_km !== null && (float) $booking->max_mitra_distance_km > 0) {
            $criteriaParts[] = 'Radius ≤ '.rtrim(rtrim(number_format((float) $booking->max_mitra_distance_km, 1), '0'), '.').' km';
        }
        $data['filter_criteria_label'] = $criteriaParts !== [] ? implode(' · ', $criteriaParts) : null;

        return $data;
    }
}
