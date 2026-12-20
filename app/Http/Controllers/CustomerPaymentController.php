<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\MidtransCoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerPaymentController extends Controller
{
    public function __construct(private readonly MidtransCoreService $midtrans)
    {
    }
    /**
     * Render the Sprint Backlog 5 customer payment page.
     */
    public function pembayaran(Request $request, int $booking): View
    {
        return $this->renderPaymentView($request, 'customer.pembayaran', $booking);
    }

    /**
     * Render the desktop payment page.
     */
    public function desktopPembayaran(Request $request, int $booking): View
    {
        return $this->renderPaymentView($request, 'desktop.customer.pembayaran', $booking);
    }

    /**
     * Render the Sprint Backlog 5 customer digital invoice & payment success page.
     */
    public function invoice(Request $request, int $booking): View
    {
        return $this->renderPaymentView($request, 'customer.invoice', $booking);
    }

    /**
     * Render the desktop digital invoice & payment success page.
     */
    public function desktopInvoice(Request $request, int $booking): View
    {
        return $this->renderPaymentView($request, 'desktop.customer.invoice', $booking);
    }

    /**
     * Never leak booking/payment PII to unauthenticated visitors or other customers (SEC-03).
     * Token-based browser clients hydrate details via GET /api/bookings/{id} after authenticating.
     */
    private function renderPaymentView(Request $request, string $viewName, int $booking): View
    {
        $user = $request->user();
        $bookingModel = null;

        if ($user) {
            $found = Booking::with(['servicePackage', 'latestPayment'])->find($booking);
            if ($found) {
                if ((int) $found->customer_id !== (int) $user->id) {
                    abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
                }
                $bookingModel = $found;
            }
        }

        return view($viewName, [
            'bookingId' => $booking,
            'booking' => $bookingModel,
            'midtransEnabled' => $this->midtrans->isConfiguredDriver(),
            'midtransIsProduction' => $this->midtrans->isProduction(),
            'midtransClientKey' => $this->midtrans->clientKey(),
            'midtransSnapJsUrl' => $this->midtrans->snapJsUrl(),
        ]);
    }
}
