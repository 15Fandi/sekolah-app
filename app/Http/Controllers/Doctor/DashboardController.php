<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Article;
use App\Models\Booking;
use App\Models\DoctorSchedule;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ambil user login
        $user = Auth::user();

        // ambil doctor yang login
        $doctor = $user->doctor;

        if (!$doctor) {
            abort(403, 'Doctor profile belum terhubung ke akun user');
        }

        $newBookings = Booking::where('doctor_id', $doctor->id)
    ->where('status', 'pending')
    ->latest()
    ->take(5)
    ->get();


     $chartLabels = [];

$chartData = [];

for ($i = 6; $i >= 0; $i--) {

    $date = now()->subDays($i);

    $chartLabels[] = $date->format('d M');

    $chartData[] = Booking::where('doctor_id', $doctor->id)
        ->whereDate('booking_date', $date)
        ->count();

}

$schedules = $doctor->schedules()
    ->orderBy('day')
    ->get();
        // ==============================
        // BOOKING DOKTER INI SAJA
        // ==============================
        $todayBookings = Booking::where('doctor_id', $doctor->id)
            ->whereDate('booking_date', Carbon::today())
            ->count();

        $pendingBookings = Booking::where('doctor_id', $doctor->id)
            ->where('status', 'pending')
            ->count();

        $confirmedBookings = Booking::where('doctor_id', $doctor->id)
            ->where('status', 'confirmed')
            ->count();

        $completedBookings = Booking::where('doctor_id', $doctor->id)
            ->where('status', 'completed')
            ->count();

        // ==============================
        // SCHEDULE HARI INI
        // ==============================
        $todaySchedule = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('day', Carbon::now()->format('l'))
            ->first();

        // ==============================
        // LIST BOOKING HARI INI
        // ==============================
        $todayBookingList = Booking::where('doctor_id', $doctor->id)
            ->whereDate('booking_date', Carbon::today())
            ->orderBy('booking_time')
            ->get();

        return view('doctor.dashboard', [
            'doctor' => $doctor,

            'todayBookings' => $todayBookings,
            'pendingBookings' => $pendingBookings,
            'confirmedBookings' => $confirmedBookings,
            'completedBookings' => $completedBookings,

            'newBookings' => $newBookings,
            'todaySchedule' => $todaySchedule,
            'todayBookingList' => $todayBookingList,

            'chartLabels'=>$chartLabels,
'chartData'=>$chartData,

'schedules'=>$schedules,
        ]);


       
    }

    
}