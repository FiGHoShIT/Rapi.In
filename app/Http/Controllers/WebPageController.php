<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class WebPageController extends Controller
{
    public function customerMitraShow(int $id): View
    {
        return view('customer.mitra-profil-publik', ['mitraId' => $id]);
    }

    public function desktopCustomerMitraShow(int $id): View
    {
        return view('desktop.customer.mitra-profil-publik', ['mitraId' => $id]);
    }

    public function customerPesananShow(int $booking): View
    {
        return view('customer.pesanan-detail', ['bookingId' => $booking]);
    }

    public function desktopCustomerPesananShow(int $booking): View
    {
        return view('desktop.customer.pesanan-detail', ['bookingId' => $booking]);
    }

    public function mitraPesananShow(int $id): View
    {
        return view('mitra.detail-pesanan', ['orderId' => $id]);
    }

    public function desktopMitraPesananShow(int $id): View
    {
        return view('desktop.mitra.detail-pesanan', ['orderId' => $id]);
    }

    public function mitraPesananProgres(int $booking): View
    {
        return view('mitra.progres', ['bookingId' => $booking]);
    }

    public function desktopMitraPesananProgres(int $booking): View
    {
        return view('desktop.mitra.progres', ['bookingId' => $booking]);
    }

    public function mitraCustomerShow(int $id): View
    {
        return view('mitra.customer-profil-publik', ['customerId' => $id]);
    }

    public function desktopMitraCustomerShow(int $id): View
    {
        return view('desktop.mitra.customer-profil-publik', ['customerId' => $id]);
    }

    public function adminTransactionShow(int $id): View
    {
        return view('admin.detail-audit-transaksi', ['transactionId' => $id]);
    }
}
