<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;

class BookingPdfController extends Controller
{
    public function download($id)
    {
        $booking = Booking::with('doctor')->findOrFail($id);

        $pdf = Pdf::loadView(
            'pdf.booking-patient',
            compact('booking')
        );

        return $pdf->download(
            'Booking-'.$booking->patient_name.'.pdf'
        );
    }
}