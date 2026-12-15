<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\ServiceAddon;
use App\Models\ServicePackage;
use App\Models\User;
use App\Services\EscrowService;
use App\Services\MitraMatchingService;
use App\Services\ServicePricingCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(
        private readonly EscrowService $escrow,
        private readonly MitraMatchingService $matcher
    ) {
    }
    /**
     * List bookings owned by the currently authenticated customer.
     */
    public function index(Request $request): JsonResponse
    {
        $bookings = Booking::with('servicePackage')
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->limit(200)
            ->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }

    /**
     * List booking history for the authenticated customer with optional status filter.
     */
    public function history(Request $request): JsonResponse
    {
        $this->escrow->autoReleaseExpired();
        $statusFilter = strtolower(trim((string) $request->query('status', 'semua')));

        $query = Booking::with([
            'servicePackage',
            'mitra:id,name,phone,avatar',
            'preferredMitra:id,name,phone,avatar',
            'latestPayment',
            'customerReview',
        ])
            ->where('customer_id', $request->user()->id)
            ->latest();

        if ($statusFilter === Booking::STATUS_SELESAI) {
            $query->where('status', Booking::STATUS_SELESAI);
        } elseif ($statusFilter === 'berjalan') {
            $query->whereIn('status', [
                Booking::STATUS_MENUNGGU_PEMBAYARAN,
                Booking::STATUS_MENCARI_MITRA,
                Booking::STATUS_DITERIMA,
                Booking::STATUS_DALAM_PERJALANAN,
                Booking::STATUS_DIKERJAKAN,
                Booking::STATUS_MENUNGGU_KONFIRMASI,
            ]);
        }

        $bookings = $query->limit(200)->get();

        return response()->json([
            'bookings' => $bookings,
            'filter' => $statusFilter,
        ]);
    }

    /**
     * Create a new booking after server-side schedule & pricing validation.
     */
    public function store(Request $request, ServicePricingCalculator $calculator): JsonResponse
    {
        $validated = $request->validate(
            [
                'package_slug' => [
                    'required',
                    'string',
                    Rule::exists('service_packages', 'slug')->where('is_active', true),
                ],
                'room_count' => ['required', 'integer', 'min:1', 'max:50'],
                'area_sqm' => ['required', 'integer', 'min:10', 'max:1000'],
                'addon_ids' => ['sometimes', 'nullable', 'array'],
                'addon_ids.*' => [
                    'integer',
                    Rule::exists('service_addons', 'id')->where('is_active', true),
                ],
                'scheduled_date' => ['required', 'date'],
                'scheduled_time' => ['required', 'date_format:H:i'],
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
                'address' => ['required', 'string', 'min:5', 'max:1000'],
                'address_notes' => ['required', 'string', 'min:3', 'max:1000'],
                'preferred_mitra_id' => ['sometimes', 'nullable', 'integer', 'exists:users,id'],
                'min_mitra_rating' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:5'],
                'max_mitra_distance_km' => ['sometimes', 'nullable', 'numeric', 'min:1', 'max:200'],
            ],
            [
                'package_slug.required' => 'Paket layanan wajib dipilih.',
                'package_slug.exists' => 'Paket layanan tidak ditemukan atau tidak aktif.',
                'room_count.required' => 'Jumlah kamar wajib diisi.',
                'room_count.min' => 'Jumlah kamar minimal 1.',
                'area_sqm.required' => 'Luas ruangan wajib diisi.',
                'area_sqm.min' => 'Luas ruangan minimal 10 m².',
                'scheduled_date.required' => 'Tanggal kedatangan wajib dipilih.',
                'scheduled_date.date' => 'Format tanggal kedatangan tidak valid.',
                'scheduled_time.required' => 'Jam kedatangan wajib dipilih.',
                'scheduled_time.date_format' => 'Format jam kedatangan harus HH:MM.',
                'latitude.required' => 'Koordinat lokasi (latitude) wajib ditentukan pada peta.',
                'latitude.numeric' => 'Format koordinat latitude tidak valid.',
                'latitude.between' => 'Koordinat latitude harus antara -90 dan 90.',
                'longitude.required' => 'Koordinat lokasi (longitude) wajib ditentukan pada peta.',
                'longitude.numeric' => 'Format koordinat longitude tidak valid.',
                'longitude.between' => 'Koordinat longitude harus antara -180 dan 180.',
                'address.required' => 'Alamat lengkap wajib diisi.',
                'address.min' => 'Alamat lengkap minimal 5 karakter.',
                'address_notes.required' => 'Catatan patokan & kamar wajib diisi.',
                'address_notes.min' => 'Catatan patokan & kamar minimal 3 karakter.',
                'preferred_mitra_id.integer' => 'ID mitra favorit tidak valid.',
                'preferred_mitra_id.exists' => 'Mitra favorit tidak ditemukan.',
            ]
        );

        $scheduledDateStr = Carbon::parse($validated['scheduled_date'], 'Asia/Jakarta')->format('Y-m-d');
        $scheduledAt = Carbon::createFromFormat(
            'Y-m-d H:i',
            $scheduledDateStr.' '.$validated['scheduled_time'],
            'Asia/Jakarta'
        );

        if ($scheduledAt->lessThanOrEqualTo(Carbon::now('Asia/Jakarta'))) {
            throw ValidationException::withMessages([
                'scheduled_time' => ['Tanggal atau jam kedatangan sudah terlewat.'],
            ]);
        }

        $preferredMitraId = null;
        if (! empty($validated['preferred_mitra_id'])) {
            $preferredMitra = User::find((int) $validated['preferred_mitra_id']);
            if (! $preferredMitra || $preferredMitra->role !== User::ROLE_MITRA) {
                throw ValidationException::withMessages([
                    'preferred_mitra_id' => ['Mitra favorit yang dipilih bukan akun mitra yang valid.'],
                ]);
            }
            $preferredMitraId = $preferredMitra->id;
        }

        $minMitraRating = (isset($validated['min_mitra_rating']) && (float) $validated['min_mitra_rating'] > 0)
            ? round((float) $validated['min_mitra_rating'], 1)
            : null;
        $maxMitraDistanceKm = (isset($validated['max_mitra_distance_km']) && (float) $validated['max_mitra_distance_km'] > 0)
            ? round((float) $validated['max_mitra_distance_km'], 2)
            : null;

        $matchedMitrasCount = null;
        if ($preferredMitraId === null && ($minMitraRating !== null || $maxMitraDistanceKm !== null)) {
            $matchedMitras = $this->matcher->findMatchingMitras(
                $minMitraRating,
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                $maxMitraDistanceKm,
                false
            );
            $matchedMitrasCount = $matchedMitras->count();

            if ($matchedMitrasCount === 0) {
                throw ValidationException::withMessages([
                    'mitra_filter' => [
                        'Tidak ada mitra yang sesuai kriteria di dekat lokasi Anda. Silakan turunkan batas minimal rating atau perbesar radius jarak.',
                    ],
                ]);
            }
        }

        $package = ServicePackage::active()
            ->where('slug', $validated['package_slug'])
            ->firstOrFail();

        $calc = $calculator->calculate(
            $package,
            (int) $validated['room_count'],
            (int) $validated['area_sqm'],
            $validated['addon_ids'] ?? []
        );

        $booking = Booking::create([
            'booking_code' => Booking::generateBookingCode(),
            'customer_id' => $request->user()->id,
            'mitra_id' => null,
            'preferred_mitra_id' => $preferredMitraId,
            'min_mitra_rating' => $minMitraRating,
            'max_mitra_distance_km' => $maxMitraDistanceKm,
            'service_package_id' => $package->id,
            'room_count' => (int) $validated['room_count'],
            'area_sqm' => (int) $validated['area_sqm'],
            'addon_ids' => $calc['addon_ids'],
            'scheduled_date' => $scheduledDateStr,
            'scheduled_time' => $validated['scheduled_time'],
            'latitude' => round((float) $validated['latitude'], 7),
            'longitude' => round((float) $validated['longitude'], 7),
            'address' => trim($validated['address']),
            'address_notes' => trim($validated['address_notes']),
            'total_price' => $calc['total_price'],
            'status' => Booking::STATUS_MENUNGGU_PEMBAYARAN,
        ]);

        $booking->load(['servicePackage', 'preferredMitra:id,name,phone']);

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'booking' => $booking,
            'matched_mitras_count' => $matchedMitrasCount,
            'breakdown' => $calc['breakdown'],
            'redirect_to' => '/customer/pembayaran/'.$booking->id,
        ], 201);
    }

    /**
     * Show detail of a single booking owned by the authenticated customer.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $this->escrow->autoReleaseExpired();

        $booking = Booking::with([
            'servicePackage',
            'customer:id,name,phone,avatar',
            'mitra:id,name,phone,avatar',
            'preferredMitra:id,name,phone,avatar',
            'latestPayment',
            'evidence',
            'customerReview',
            'mitraReview',
        ])->findOrFail($id);

        if ((int) $booking->customer_id !== (int) $request->user()->id) {
            return response()->json([
                'message' => 'Anda tidak memiliki akses ke pesanan ini.',
            ], 403);
        }

        $selectedAddons = ! empty($booking->addon_ids)
            ? ServiceAddon::whereIn('id', $booking->addon_ids)->orderBy('id')->get()
            : collect();

        $autoReleaseAt = ($booking->status === Booking::STATUS_MENUNGGU_KONFIRMASI
            && $booking->escrow_status === Booking::ESCROW_HELD
            && $booking->mitra_finished_at)
            ? $booking->mitra_finished_at->copy()->addHours(EscrowService::AUTO_RELEASE_HOURS)->toIso8601String()
            : null;

        return response()->json([
            'booking' => $booking,
            'evidence' => $booking->evidence,
            'selected_addons' => $selectedAddons,
            'customer_review' => $booking->customerReview,
            'mitra_review' => $booking->mitraReview,
            'mitra_reputation' => $booking->mitra
                ? $this->escrow->reputationSummary($booking->mitra, BookingReview::DIRECTION_CUSTOMER_TO_MITRA)
                : null,
            'admin_wa_url' => $this->escrow->buildAdminDisputeWaUrl($booking),
            'auto_release_at' => $autoReleaseAt,
        ]);
    }
}
