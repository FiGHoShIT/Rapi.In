<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\MitraVerification;
use App\Models\User;
use App\Services\DocumentImageCompressor;
use App\Services\EscrowService;
use App\Services\MitraMatchingService;
use App\Services\PersistentMediaStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ReviewAndEscrowController extends Controller
{
    public function __construct(
        private readonly EscrowService $escrow,
        private readonly DocumentImageCompressor $compressor,
        private readonly MitraMatchingService $matcher,
        private readonly PersistentMediaStore $mediaStore
    ) {
    }

    /**
     * Customer confirms completed job, submits mandatory rating (1-5) + optional comment/photo,
     * and releases held escrow funds (85%) directly to Mitra's available wallet.
     */
    public function confirmComplete(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();

        if ((int) $booking->customer_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        if ($booking->status !== Booking::STATUS_MENUNGGU_KONFIRMASI) {
            return response()->json([
                'message' => 'Pesanan ini belum berada pada tahap menunggu konfirmasi selesai.',
            ], 422);
        }

        if (! $booking->mitra_id) {
            return response()->json([
                'message' => 'Pesanan ini tidak memiliki mitra yang ditugaskan.',
            ], 422);
        }

        $validated = $request->validate(
            [
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
                'comment' => ['nullable', 'string', 'max:1000'],
                'photo' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
            ],
            [
                'rating.required' => 'Rating bintang (1–5) wajib diberikan saat menyelesaikan pesanan.',
                'rating.integer' => 'Rating harus berupa angka bulat 1 sampai 5.',
                'rating.min' => 'Rating minimal 1 bintang.',
                'rating.max' => 'Rating maksimal 5 bintang.',
                'comment.max' => 'Ulasan maksimal 1000 karakter.',
                'photo.image' => 'Foto ulasan harus berupa gambar.',
                'photo.mimes' => 'Foto ulasan harus berformat JPG atau PNG.',
                'photo.max' => 'Ukuran foto ulasan maksimal 5 MB.',
            ]
        );

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $compressed = $this->compressor->compress($request->file('photo'), 1600, 82);
            $photoPath = sprintf('review-photos/%d/customer_%s.jpg', $booking->id, Str::uuid());
            $this->mediaStore->put($photoPath, $compressed['binary'], $compressed['mime_type'] ?? 'image/jpeg');
        }

        $now = Carbon::now('Asia/Jakarta');

        [$updatedBooking, $review] = DB::transaction(function () use ($booking, $user, $validated, $photoPath, $now): array {
            /** @var Booking $locked */
            $locked = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();

            $review = BookingReview::updateOrCreate(
                [
                    'booking_id' => $locked->id,
                    'direction' => BookingReview::DIRECTION_CUSTOMER_TO_MITRA,
                ],
                [
                    'reviewer_id' => $user->id,
                    'reviewee_id' => $locked->mitra_id,
                    'rating' => (int) $validated['rating'],
                    'comment' => isset($validated['comment']) && trim((string) $validated['comment']) !== ''
                        ? trim((string) $validated['comment'])
                        : null,
                    'photo_path' => $photoPath,
                    'is_problematic' => false,
                ]
            );

            $locked->update([
                'status' => Booking::STATUS_SELESAI,
                'escrow_status' => Booking::ESCROW_RELEASED,
                'customer_confirmed_at' => $now,
                'completed_at' => $locked->completed_at ?? $now,
                'escrow_released_at' => $now,
                'disputed_at' => null,
                'dispute_reason' => null,
            ]);

            return [$locked->fresh(['servicePackage', 'customer:id,name,phone', 'mitra:id,name,phone', 'evidence', 'customerReview', 'mitraReview']), $review];
        });

        return response()->json([
            'message' => 'Pesanan dikonfirmasi selesai! Rating Anda tersimpan dan saldo telah diteruskan ke dompet Mitra.',
            'booking' => $updatedBooking,
            'review' => $review,
        ]);
    }

    /**
     * Customer reports dissatisfaction/dispute while waiting confirmation:
     * freezes escrow funds with Admin (stops 24h auto-release) and returns pre-filled Admin WhatsApp link.
     */
    public function dispute(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();

        if ((int) $booking->customer_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        if ($booking->status !== Booking::STATUS_MENUNGGU_KONFIRMASI) {
            return response()->json([
                'message' => 'Pengajuan kendala hanya dapat dilakukan saat pesanan menunggu konfirmasi Anda.',
            ], 422);
        }

        if ($booking->escrow_status === Booking::ESCROW_RELEASED) {
            return response()->json([
                'message' => 'Saldo pesanan ini sudah diteruskan ke mitra dan tidak dapat ditahan lagi.',
            ], 422);
        }

        $validated = $request->validate(
            [
                'reason' => ['required', 'string', 'min:10', 'max:1000'],
            ],
            [
                'reason.required' => 'Tuliskan detail keluhan atau ketidakpuasan Anda.',
                'reason.min' => 'Detail keluhan minimal 10 karakter agar Admin dapat memediasi dengan jelas.',
                'reason.max' => 'Detail keluhan maksimal 1000 karakter.',
            ]
        );

        $booking->update([
            'escrow_status' => Booking::ESCROW_DISPUTED,
            'disputed_at' => Carbon::now('Asia/Jakarta'),
            'dispute_reason' => trim($validated['reason']),
        ]);

        $booking->refresh()->load(['servicePackage', 'customer:id,name,phone', 'mitra:id,name,phone', 'evidence']);
        $adminWaUrl = $this->escrow->buildAdminDisputeWaUrl($booking);

        return response()->json([
            'message' => 'Keluhan tercatat. Saldo ditahan aman di Admin hingga masalah selesai dimediasi. Silakan hubungi Admin melalui WhatsApp.',
            'booking' => $booking,
            'admin_wa_url' => $adminWaUrl,
        ]);
    }

    /**
     * Mitra rates and reviews the Customer (safety/cooperation reputation for future Mitras).
     */
    public function reviewCustomer(Request $request, Booking $booking): JsonResponse
    {
        $user = $request->user();

        if ((int) $booking->mitra_id !== (int) $user->id) {
            return response()->json([
                'message' => 'Anda tidak berwenang menilai pelanggan pada pesanan ini.',
            ], 403);
        }

        if (! in_array($booking->status, [Booking::STATUS_MENUNGGU_KONFIRMASI, Booking::STATUS_SELESAI], true)) {
            return response()->json([
                'message' => 'Penilaian pelanggan hanya dapat diberikan setelah pekerjaan selesai dilaporkan.',
            ], 422);
        }

        $existing = BookingReview::where('booking_id', $booking->id)
            ->where('direction', BookingReview::DIRECTION_MITRA_TO_CUSTOMER)
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'Anda sudah memberikan penilaian untuk pelanggan pada pesanan ini.',
            ], 422);
        }

        $validated = $request->validate(
            [
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
                'comment' => ['nullable', 'string', 'max:1000'],
                'behavior_tags' => ['sometimes', 'nullable', 'array', 'max:5'],
                'behavior_tags.*' => ['string', 'max:60'],
                'is_problematic' => ['sometimes', 'boolean'],
            ],
            [
                'rating.required' => 'Rating bintang pelanggan (1–5) wajib dipilih.',
                'rating.min' => 'Rating minimal 1 bintang.',
                'rating.max' => 'Rating maksimal 5 bintang.',
            ]
        );

        $rating = (int) $validated['rating'];
        $isProblematic = array_key_exists('is_problematic', $validated)
            ? (bool) $validated['is_problematic']
            : ($rating <= 2);

        $tags = collect($validated['behavior_tags'] ?? [])
            ->map(fn ($t) => trim((string) $t))
            ->filter(fn ($t) => $t !== '')
            ->unique()
            ->values()
            ->all();

        $review = BookingReview::create([
            'booking_id' => $booking->id,
            'reviewer_id' => $user->id,
            'reviewee_id' => $booking->customer_id,
            'direction' => BookingReview::DIRECTION_MITRA_TO_CUSTOMER,
            'rating' => $rating,
            'comment' => isset($validated['comment']) && trim((string) $validated['comment']) !== ''
                ? trim((string) $validated['comment'])
                : null,
            'behavior_tags' => $tags ?: null,
            'is_problematic' => $isProblematic,
        ]);

        return response()->json([
            'message' => 'Penilaian reputasi pelanggan berhasil disimpan.',
            'review' => $review,
        ], 201);
    }

    /**
     * List verified Mitras with rating filter (e.g., ?min_rating=4&search=...&online_only=1) for Customers.
     */
    public function listMitras(Request $request): JsonResponse
    {
        $minRatingRaw = $request->query('min_rating');
        $minRating = is_numeric($minRatingRaw) ? max(0.0, min(5.0, (float) $minRatingRaw)) : 0.0;
        $search = trim((string) $request->query('search', ''));
        $onlineOnly = $request->boolean('online_only');
        $sort = strtolower(trim((string) $request->query('sort', 'rating_desc')));

        $latRaw = $request->query('lat');
        $lngRaw = $request->query('lng');
        $hasCoords = is_numeric($latRaw) && is_numeric($lngRaw);
        $customerLat = $hasCoords ? (float) $latRaw : null;
        $customerLng = $hasCoords ? (float) $lngRaw : null;

        $maxDistRaw = $request->query('max_distance_km');
        $maxDistanceKm = (is_numeric($maxDistRaw) && (float) $maxDistRaw > 0)
            ? min(200.0, (float) $maxDistRaw)
            : 0.0;

        $query = User::where('role', User::ROLE_MITRA)
            ->whereHas('mitraVerification', fn ($q) => $q->where('status', MitraVerification::STATUS_APPROVED));

        if ($onlineOnly) {
            $query->where('is_online', true);
        }

        if ($search !== '') {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
            $op = DB::getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where('name', $op, '%'.$escaped.'%');
        }

        $mitras = $query->with('mitraVerification:id,user_id,verified_at')->limit(100)->get();

        $completedCounts = Booking::whereIn('mitra_id', $mitras->pluck('id'))
            ->where('status', Booking::STATUS_SELESAI)
            ->selectRaw('mitra_id, COUNT(*) as cnt')
            ->groupBy('mitra_id')
            ->pluck('cnt', 'mitra_id');

        $allReviews = BookingReview::whereIn('reviewee_id', $mitras->pluck('id'))
            ->where('direction', BookingReview::DIRECTION_CUSTOMER_TO_MITRA)
            ->with('reviewer:id,name')
            ->latest()
            ->get()
            ->groupBy('reviewee_id');

        $formatted = $mitras->map(function (User $m) use ($completedCounts, $allReviews, $hasCoords, $customerLat, $customerLng): array {
            $revs = $allReviews->get($m->id, collect());
            $count = $revs->count();
            $avg = $count > 0 ? round((float) $revs->avg('rating'), 1) : null;
            $photosCount = $revs->whereNotNull('photo_path')->count();
            $latest = $revs->first();

            $distanceKm = ($hasCoords && $m->latitude !== null && $m->longitude !== null)
                ? $this->matcher->distanceKm($customerLat, $customerLng, (float) $m->latitude, (float) $m->longitude)
                : null;

            return [
                'id' => $m->id,
                'name' => $m->name,
                'avatar' => $m->avatar_url,
                'avatar_url' => $m->avatar_url,
                'is_online' => (bool) $m->is_online,
                'distance_km' => $distanceKm,
                'verified_at' => $m->mitraVerification?->verified_at?->toIso8601String(),
                'completed_orders_count' => (int) ($completedCounts[$m->id] ?? 0),
                'avg_rating' => $avg,
                'reviews_count' => $count,
                'photos_count' => $photosCount,
                'latest_review' => $latest ? [
                    'rating' => $latest->rating,
                    'comment' => $latest->comment,
                    'reviewer_name' => $this->maskPersonName($latest->reviewer?->name),
                    'created_at' => $latest->created_at?->toIso8601String(),
                ] : null,
            ];
        });

        if ($minRating > 0) {
            $formatted = $formatted->filter(
                fn (array $item) => $item['avg_rating'] !== null && $item['avg_rating'] >= $minRating
            );
        }

        if ($maxDistanceKm > 0 && $hasCoords) {
            $formatted = $formatted->filter(
                fn (array $item) => $item['distance_km'] !== null && $item['distance_km'] <= $maxDistanceKm
            );
        }

        if ($sort === 'distance_asc' && $hasCoords) {
            $formatted = $formatted->sortBy(fn (array $a) => $a['distance_km'] ?? 999999);
        } elseif ($sort === 'orders_desc') {
            $formatted = $formatted->sortByDesc('completed_orders_count');
        } else {
            $formatted = $formatted->sort(function (array $a, array $b): int {
                $ra = $a['avg_rating'] ?? -1;
                $rb = $b['avg_rating'] ?? -1;
                if ($ra !== $rb) {
                    return $rb <=> $ra;
                }

                return $b['reviews_count'] <=> $a['reviews_count'];
            });
        }

        $items = $formatted->values()->all();

        return response()->json([
            'mitras' => $items,
            'matched_count' => count($items),
            'empty_message' => count($items) === 0
                ? 'Tidak ada mitra yang sesuai kriteria di dekat lokasi Anda.'
                : null,
            'filters' => [
                'min_rating' => $minRating,
                'max_distance_km' => $maxDistanceKm > 0 ? $maxDistanceKm : null,
                'lat' => $customerLat,
                'lng' => $customerLng,
                'search' => $search,
                'online_only' => $onlineOnly,
                'sort' => $sort,
            ],
        ]);
    }

    /**
     * Public profile of an approved Mitra visible to Customers:
     * stars, distribution, completed orders, customer reviews & review photos (NO private phone/email/KTP/SKCK).
     */
    public function mitraPublicProfile(int $id): JsonResponse
    {
        $mitra = User::where('id', $id)
            ->where('role', User::ROLE_MITRA)
            ->whereHas('mitraVerification', fn ($q) => $q->where('status', MitraVerification::STATUS_APPROVED))
            ->with('mitraVerification:id,user_id,verified_at')
            ->firstOrFail();

        $reputation = $this->escrow->reputationSummary($mitra, BookingReview::DIRECTION_CUSTOMER_TO_MITRA);
        $completedOrdersCount = Booking::where('mitra_id', $mitra->id)
            ->where('status', Booking::STATUS_SELESAI)
            ->count();

        $reviews = BookingReview::where('reviewee_id', $mitra->id)
            ->where('direction', BookingReview::DIRECTION_CUSTOMER_TO_MITRA)
            ->with(['reviewer:id,name,avatar', 'booking.servicePackage:id,name'])
            ->latest()
            ->limit(50)
            ->get();

        $reviewItems = $reviews->map(fn (BookingReview $r) => [
            'id' => $r->id,
            'rating' => $r->rating,
            'comment' => $r->comment,
            'photo_url' => $r->photo_url,
            'reviewer_name' => $this->maskPersonName($r->reviewer?->name),
            'reviewer_avatar_url' => $r->reviewer?->avatar_url,
            'service_name' => $r->booking?->servicePackage?->name ?? 'Layanan Kebersihan',
            'created_at' => $r->created_at?->toIso8601String(),
        ])->values();

        $photoGallery = $reviewItems
            ->filter(fn (array $item) => ! empty($item['photo_url']))
            ->values();

        return response()->json([
            'mitra' => [
                'id' => $mitra->id,
                'name' => $mitra->name,
                'avatar' => $mitra->avatar_url,
                'avatar_url' => $mitra->avatar_url,
                'is_online' => (bool) $mitra->is_online,
                'is_verified' => true,
                'verified_at' => $mitra->mitraVerification?->verified_at?->toIso8601String(),
                'joined_at' => $mitra->created_at?->toIso8601String(),
                'completed_orders_count' => $completedOrdersCount,
            ],
            'reputation' => $reputation,
            'reviews' => $reviewItems,
            'review_photos' => $photoGallery,
        ]);
    }

    /**
     * Customer reputation profile visible strictly to verified Mitras and Admins
     * so Mitras can assess whether a Customer is cooperative or frequently problematic.
     */
    public function customerPublicProfile(Request $request, int $id): JsonResponse
    {
        $actor = $request->user();
        if ($actor->role === User::ROLE_MITRA && ! $actor->isVerifiedMitra()) {
            return response()->json([
                'message' => 'Akun mitra Anda belum terverifikasi.',
            ], 403);
        }

        $customer = User::where('id', $id)
            ->where('role', User::ROLE_CUSTOMER)
            ->firstOrFail();

        $reputation = $this->escrow->reputationSummary($customer, BookingReview::DIRECTION_MITRA_TO_CUSTOMER);

        $totalOrders = Booking::where('customer_id', $customer->id)->count();
        $completedOrders = Booking::where('customer_id', $customer->id)
            ->where('status', Booking::STATUS_SELESAI)
            ->count();
        $disputedOrders = Booking::where('customer_id', $customer->id)
            ->whereIn('escrow_status', [Booking::ESCROW_DISPUTED, Booking::ESCROW_REFUNDED])
            ->count();

        $reviews = BookingReview::where('reviewee_id', $customer->id)
            ->where('direction', BookingReview::DIRECTION_MITRA_TO_CUSTOMER)
            ->with(['reviewer:id,name,avatar', 'booking.servicePackage:id,name'])
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn (BookingReview $r) => [
                'id' => $r->id,
                'rating' => $r->rating,
                'comment' => $r->comment,
                'behavior_tags' => $r->behavior_tags ?? [],
                'is_problematic' => (bool) $r->is_problematic,
                'mitra_name' => $this->maskPersonName($r->reviewer?->name),
                'mitra_avatar_url' => $r->reviewer?->avatar_url,
                'service_name' => $r->booking?->servicePackage?->name ?? 'Layanan Kebersihan',
                'created_at' => $r->created_at?->toIso8601String(),
            ])->values();

        return response()->json([
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'avatar' => $customer->avatar_url,
                'avatar_url' => $customer->avatar_url,
                'joined_at' => $customer->created_at?->toIso8601String(),
                'total_orders_count' => $totalOrders,
                'completed_orders_count' => $completedOrders,
                'disputed_orders_count' => $disputedOrders,
            ],
            'reputation' => $reputation,
            'reviews' => $reviews,
        ]);
    }

    private function maskPersonName(?string $name): string
    {
        $clean = trim((string) $name);
        if ($clean === '') {
            return 'Pengguna Rapi.in';
        }
        $parts = preg_split('/\s+/', $clean) ?: [$clean];
        $first = $parts[0];
        if (count($parts) === 1) {
            return $first;
        }
        $lastInitial = mb_strtoupper(mb_substr($parts[count($parts) - 1], 0, 1));

        return "{$first} {$lastInitial}.";
    }
}
