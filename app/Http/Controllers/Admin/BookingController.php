<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    /**
     * ===================================
     * DAFTAR BOOKING
     * ===================================
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $status = $request->status;
        $doctor = $request->doctor_id;
        $date   = $request->booking_date;

        $booking = Booking::with('doctor')

            ->when($search, function ($q) use ($search) {

                $q->where(function ($query) use ($search) {

                    $query->where('patient_name', 'like', "%{$search}%")
                          ->orWhere('phone', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");

                });

            })

            ->when($status, function ($q) use ($status) {

                $q->where('status', $status);

            })

            ->when($doctor, function ($q) use ($doctor) {

                $q->where('doctor_id', $doctor);

            })

            ->when($date, function ($q) use ($date) {

                $q->whereDate('booking_date', $date);

            })

            ->latest()

            ->paginate(10)

            ->withQueryString();

        $doctors = Doctor::orderBy('name')->get();

        return view(
            'admin.booking.index',
            compact(
                'booking',
                'doctors',
                'search',
                'status',
                'doctor',
                'date'
            )
        );
    }

    /**
     * ===================================
     * DETAIL BOOKING
     * ===================================
     */
    public function show($id)
    {
        $booking = Booking::with('doctor')
            ->findOrFail($id);

        return view(
            'admin.booking.show',
            compact('booking')
        );
    }

    /**
     * ===================================
     * KONFIRMASI BOOKING
     * ===================================
     */
    public function confirm($id)
    {
        $booking = Booking::findOrFail($id);

        DB::beginTransaction();

        try {

            $booking->update([
                'status' => 'confirmed'
            ]);

            DB::commit();

            return back()->with(
                'success',
                'Booking berhasil dikonfirmasi.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal mengkonfirmasi booking.'
            );

        }
    }

    /**
     * ===================================
     * BOOKING SELESAI
     * ===================================
     */
    public function complete($id)
    {
        $booking = Booking::findOrFail($id);

        DB::beginTransaction();

        try {

            $booking->update([
                'status' => 'completed'
            ]);

            DB::commit();

            return back()->with(
                'success',
                'Booking telah selesai.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal mengubah status booking.'
            );

        }
    }

    /**
     * ===================================
     * BATALKAN BOOKING
     * ===================================
     */
    public function cancel($id)
    {
        $booking = Booking::findOrFail($id);

        DB::beginTransaction();

        try {

            $booking->update([
                'status' => 'cancelled'
            ]);

            DB::commit();

            return back()->with(
                'success',
                'Booking berhasil dibatalkan.'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal membatalkan booking.'
            );

        }
    }

    /**
     * ===================================
     * HAPUS BOOKING
     * ===================================
     */
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        DB::beginTransaction();

        try {

            $booking->delete();

            DB::commit();

            return redirect()
                ->route('admin.bookings.index')
                ->with(
                    'success',
                    'Booking berhasil dihapus.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->route('admin.bookings.index')
                ->with(
                    'error',
                    'Booking gagal dihapus.'
                );

        }
    }
}