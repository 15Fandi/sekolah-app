<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * ==================================================
     * DAFTAR BOOKING DOKTER
     * ==================================================
     */
    public function index()
    {
        $doctor = Auth::user()->doctor;

        $bookings = Booking::where('doctor_id', $doctor->id)
            ->latest('booking_date')
            ->latest('booking_time')
            ->paginate(10);

        return view(
            'doctor.bookings.index',
            compact('bookings')
        );
    }

    /**
     * ==================================================
     * DETAIL BOOKING
     * ==================================================
     */
    public function show($id)
    {
        $doctor = Auth::user()->doctor;

        $booking = Booking::where(
            'doctor_id',
            $doctor->id
        )->findOrFail($id);

        return view(
            'doctor.bookings.show',
            compact('booking')
        );
    }

    /**
     * ==================================================
     * KONFIRMASI BOOKING
     * ==================================================
     */
    public function confirm($id)
    {
        $doctor = Auth::user()->doctor;

        $booking = Booking::where('doctor_id', $doctor->id)
            ->findOrFail($id);

        $booking->update([
            'status' => 'confirmed'
        ]);

        return back()->with(
            'success',
            'Booking berhasil dikonfirmasi.'
        );
    }

    /**
     * ==================================================
     * SELESAIKAN BOOKING
     * ==================================================
     */
    public function complete($id)
    {
        $doctor = Auth::user()->doctor;

        $booking = Booking::where('doctor_id', $doctor->id)
            ->findOrFail($id);

        $booking->update([
            'status' => 'completed'
        ]);

        return back()->with(
            'success',
            'Pemeriksaan telah selesai.'
        );
    }
}