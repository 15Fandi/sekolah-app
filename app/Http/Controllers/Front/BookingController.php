<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * ==========================================
     * FORM BOOKING
     * ==========================================
     */
    public function create()
    {
        $doctors = Doctor::orderBy('name')->get();

        return view('pages.booking', compact('doctors'));
    }

    /**
     * ==========================================
     * SLOT YANG TERSEDIA (AJAX)
     * ==========================================
     */
    public function availableSlots(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date'      => 'required|date'
        ]);

        $day = Carbon::parse($request->date)->format('l');

        $schedule = DoctorSchedule::where('doctor_id', $request->doctor_id)
            ->where('day', $day)
            ->where('is_active', 1)
            ->first();

        if (!$schedule) {
            return response()->json([]);
        }

        $slots = [];

        $start = Carbon::parse($schedule->start_time);
        $end   = Carbon::parse($schedule->end_time);

        while ($start < $end) {

            $slots[] = $start->format('H:i');

            $start->addMinutes($schedule->slot_duration);
        }

        $booked = Booking::where('doctor_id', $request->doctor_id)
            ->whereDate('booking_date', $request->date)
            ->pluck('booking_time')
            ->map(function ($time) {
                return Carbon::parse($time)->format('H:i');
            })
            ->toArray();

        $available = array_values(array_diff($slots, $booked));

        return response()->json($available);
    }
/**
 * ==========================================
 * SIMPAN BOOKING
 * ==========================================
 */
public function store(Request $request)
{
    $validated = $request->validate([

        'doctor_id'      => 'required|exists:doctors,id',

        'patient_name'   => 'required|max:100',

        'phone'          => 'required|max:20',

        'email'          => 'nullable|email',

        'booking_date'   => 'required|date|after_or_equal:today',

        'booking_time'   => 'required',

        'complaint'      => 'nullable|max:1000',

    ]);

    DB::beginTransaction();

    try {

        /*
        |--------------------------------------------------------------------------
        | Cek Slot Masih Tersedia
        |--------------------------------------------------------------------------
        */

        $exists = Booking::where('doctor_id', $validated['doctor_id'])
            ->whereDate('booking_date', $validated['booking_date'])
            ->where('booking_time', $validated['booking_time'])
            ->exists();

        if ($exists) {

            DB::rollBack();

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Maaf, slot tersebut baru saja diambil pasien lain.'
                );

        }

        /*
        |--------------------------------------------------------------------------
        | Simpan Booking
        |--------------------------------------------------------------------------
        */

        $booking = Booking::create([

            'doctor_id'     => $validated['doctor_id'],

            'patient_name'  => $validated['patient_name'],

            'phone'         => $validated['phone'],

            'email'         => $validated['email'],

            'booking_date'  => $validated['booking_date'],

            'booking_time'  => $validated['booking_time'],

            'complaint'     => $validated['complaint'],

            'status'        => 'pending',

        ]);

        DB::commit();

        return redirect()
            ->route('booking.success')
            ->with('success', 'Booking berhasil dibuat.')
            ->with('booking_id', $booking->id);

    } catch (\Exception $e) {

        DB::rollBack();

        return back()
            ->withInput()
            ->with(
                'error',
                'Booking gagal dibuat. ' . $e->getMessage()
            );

    }
}
  /**
 * ==========================================
 * HALAMAN SUKSES
 * ==========================================
 */
public function success()
{
    return view('pages.booking-success');
}
}