<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingReview;
use App\Models\MitraVerification;
use App\Models\User;
use Illuminate\Support\Collection;

class MitraMatchingService
{
    /**
     * Calculate great-circle distance (in km) between two GPS points using the Haversine formula.
     */
    public function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1 - $a)));

        return round($earthRadiusKm * $c, 2);
    }

    /**
     * Return average customer-to-mitra rating for a Mitra, or null if no reviews yet.
     */
    public function averageMitraRating(int $mitraId): ?float
    {
        $avg = BookingReview::where('reviewee_id', $mitraId)
            ->where('direction', BookingReview::DIRECTION_CUSTOMER_TO_MITRA)
            ->avg('rating');

        return $avg !== null ? round((float) $avg, 1) : null;
    }

    /**
     * Determine whether a Mitra qualifies to receive notifications for, view, and accept a Booking
     * based on preferred_mitra_id, min_mitra_rating, and max_mitra_distance_km.
     */
    public function mitraMatchesBooking(User $mitra, Booking $booking, ?float $precomputedAvgRating = null): bool
    {
        if (! $mitra->isVerifiedMitra()) {
            return false;
        }

        if ($booking->preferred_mitra_id !== null && (int) $booking->preferred_mitra_id !== (int) $mitra->id) {
            return false;
        }

        $minRating = $booking->min_mitra_rating !== null ? (float) $booking->min_mitra_rating : 0.0;
        if ($minRating > 0.0) {
            $avg = func_num_args() >= 3 ? $precomputedAvgRating : $this->averageMitraRating($mitra->id);
            if ($avg === null || $avg < $minRating) {
                return false;
            }
        }

        $maxDistance = $booking->max_mitra_distance_km !== null ? (float) $booking->max_mitra_distance_km : 0.0;
        if ($maxDistance > 0.0 && $booking->latitude !== null && $booking->longitude !== null) {
            if ($mitra->latitude === null || $mitra->longitude === null) {
                return false;
            }
            $dist = $this->distanceKm(
                (float) $booking->latitude,
                (float) $booking->longitude,
                (float) $mitra->latitude,
                (float) $mitra->longitude
            );
            if ($dist > $maxDistance) {
                return false;
            }
        }

        return true;
    }

    /**
     * Find all verified Mitras matching the given filter criteria (rating + proximity radius + optional online flag).
     *
     * @return Collection<int, array{mitra: User, avg_rating: float|null, distance_km: float|null}>
     */
    public function findMatchingMitras(
        ?float $minRating = null,
        ?float $lat = null,
        ?float $lng = null,
        ?float $maxDistanceKm = null,
        bool $onlineOnly = false
    ): Collection {
        $query = User::where('role', User::ROLE_MITRA)
            ->whereHas('mitraVerification', fn ($q) => $q->where('status', MitraVerification::STATUS_APPROVED));

        if ($onlineOnly) {
            $query->where('is_online', true);
        }

        $mitras = $query->get();
        if ($mitras->isEmpty()) {
            return collect();
        }

        $avgMap = BookingReview::whereIn('reviewee_id', $mitras->pluck('id'))
            ->where('direction', BookingReview::DIRECTION_CUSTOMER_TO_MITRA)
            ->selectRaw('reviewee_id, AVG(rating) as avg_rating')
            ->groupBy('reviewee_id')
            ->pluck('avg_rating', 'reviewee_id');

        $minR = ($minRating !== null && $minRating > 0) ? $minRating : 0.0;
        $maxD = ($maxDistanceKm !== null && $maxDistanceKm > 0) ? $maxDistanceKm : 0.0;
        $hasCustomerCoords = $lat !== null && $lng !== null;

        return $mitras->map(function (User $m) use ($avgMap, $hasCustomerCoords, $lat, $lng): array {
            $rawAvg = $avgMap[$m->id] ?? null;
            $avg = $rawAvg !== null ? round((float) $rawAvg, 1) : null;
            $dist = ($hasCustomerCoords && $m->latitude !== null && $m->longitude !== null)
                ? $this->distanceKm($lat, $lng, (float) $m->latitude, (float) $m->longitude)
                : null;

            return [
                'mitra' => $m,
                'avg_rating' => $avg,
                'distance_km' => $dist,
            ];
        })->filter(function (array $row) use ($minR, $maxD): bool {
            if ($minR > 0.0 && ($row['avg_rating'] === null || $row['avg_rating'] < $minR)) {
                return false;
            }
            if ($maxD > 0.0) {
                if ($row['distance_km'] === null || $row['distance_km'] > $maxD) {
                    return false;
                }
            }

            return true;
        })->values();
    }
}
