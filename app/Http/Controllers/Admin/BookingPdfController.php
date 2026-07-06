<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BookingPdfController extends Controller
{
    public function monthly(Request $request)
    {
        $month = $request->month ?? date('m');
        $year  = $request->year ?? date('Y');

        $bookings = Booking::with('doctor')
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        $pdf = Pdf::loadView(
            'pdf.booking-admin',
            compact(
                'bookings',
                'month',
                'year'
            )
        );

        return $pdf->download(
            "Booking-$month-$year.pdf"
        );
    }
}