<?php

namespace App\Http\Controllers\Doctor;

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

        $doctorId = auth()->user()->doctor_id;

        $bookings = Booking::with('doctor')
            ->where('doctor_id', $doctorId)
            ->whereMonth('booking_date', $month)
            ->whereYear('booking_date', $year)
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        $pdf = Pdf::loadView(
            'pdf.booking-doctor',
            compact(
                'bookings',
                'month',
                'year'
            )
        );

        return $pdf->download(
            "Booking-Dokter-$month-$year.pdf"
        );
    }
}