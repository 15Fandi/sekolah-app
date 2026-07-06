<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Booking;
use App\Models\Doctor;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Statistik
        |--------------------------------------------------------------------------
        */

        $totalDoctors = Doctor::count();

        $totalArticles = Article::count();

        $totalUsers = User::count();

        $totalBookings = Booking::count();

        /*
        |--------------------------------------------------------------------------
        | Booking
        |--------------------------------------------------------------------------
        */

        $todayBookings = Booking::whereDate(
            'booking_date',
            Carbon::today()
        )->count();

        $pendingBookings = Booking::where(
            'status',
            'pending'
        )->count();

        $confirmedBookings = Booking::where(
            'status',
            'confirmed'
        )->count();

        $completedBookings = Booking::where(
            'status',
            'completed'
        )->count();

        $cancelledBookings = Booking::where(
            'status',
            'cancelled'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | Artikel
        |--------------------------------------------------------------------------
        */

        $draftArticles = Article::where(
            'status',
            'draft'
        )->count();

        $publishedArticles = Article::where(
            'status',
            'published'
        )->count();

        /*
        |--------------------------------------------------------------------------
        | Data Terbaru
        |--------------------------------------------------------------------------
        */

        $latestDoctors = Doctor::latest()
            ->take(5)
            ->get();

        $latestArticles = Article::latest()
            ->take(5)
            ->get();

        $latestBookings = Booking::with('doctor')
            ->latest()
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | View
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(

            'totalDoctors',

            'totalArticles',

            'totalUsers',

            'totalBookings',

            'todayBookings',

            'pendingBookings',

            'confirmedBookings',

            'completedBookings',

            'cancelledBookings',

            'draftArticles',

            'publishedArticles',

            'latestDoctors',

            'latestArticles',

            'latestBookings'

        ));
    }
}