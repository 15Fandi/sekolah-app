<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| ADMIN CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\DoctorScheduleController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;

use App\Http\Controllers\Admin\BookingPdfController;

/*
|--------------------------------------------------------------------------
| DOCTOR CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\ArticleController as DoctorArticleController;
use App\Http\Controllers\Doctor\BookingController as DoctorBookingController;
use App\Http\Controllers\Doctor\ScheduleController as DoctorPracticeScheduleController;
use App\Http\Controllers\Doctor\BookingPdfController as DoctorBookingPdfController;


/*
|--------------------------------------------------------------------------
| FRONT CONTROLLERS
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\DoctorController as FrontDoctorController;
use App\Http\Controllers\Front\ArticleController as FrontArticleController;
use App\Http\Controllers\Front\BookingController as FrontBookingController;



/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::view('/about', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');
Route::view('/facilities', 'pages.facilities')->name('facilities');
Route::view('/education', 'pages.education')->name('education');
Route::view('/contact', 'pages.contact')->name('contact');

/*
|--------------------------------------------------------------------------
| FRONTEND
|--------------------------------------------------------------------------
*/

Route::get('/doctors', [FrontDoctorController::class, 'index'])->name('doctors');

Route::get('/articles', [FrontArticleController::class, 'index'])->name('articles');

Route::get('/articles/{slug}', [FrontArticleController::class, 'show'])->name('article.show');


Route::get(
    '/booking/pdf/{id}',
    [\App\Http\Controllers\Front\BookingPdfController::class, 'download']
)->name('booking.pdf');
/*
|--------------------------------------------------------------------------
| FRONT BOOKING
|--------------------------------------------------------------------------
*/

Route::get('/booking', [FrontBookingController::class, 'create'])->name('booking.create');

Route::post('/booking', [FrontBookingController::class, 'store'])->name('booking.store');

Route::get('/booking-success', [FrontBookingController::class, 'success'])->name('booking.success');

Route::get('/booking/slots', [FrontBookingController::class, 'availableSlots'])->name('booking.slots');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';



/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminDashboardController::class,'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Doctors
        |--------------------------------------------------------------------------
        */

        Route::resource('doctors', DoctorController::class);

        /*
        |--------------------------------------------------------------------------
        | Login Dokter
        |--------------------------------------------------------------------------
        */

        Route::get(
            'doctors/{doctor}/account',
            [DoctorController::class,'account']
        )->name('doctors.account');

        Route::post(
            'doctors/{doctor}/account',
            [DoctorController::class,'saveAccount']
        )->name('doctors.account.store');

        Route::put(
            'doctors/{doctor}/account/reset-password',
            [DoctorController::class,'resetPassword']
        )->name('doctors.account.reset-password');

        /*
        |--------------------------------------------------------------------------
        | Jadwal Praktik Dokter
        |--------------------------------------------------------------------------
        */

        Route::get(
            'doctors/{doctor}/schedules',
            [DoctorController::class,'schedules']
        )->name('doctors.schedules');

        Route::post(
            'doctors/{doctor}/schedules',
            [DoctorController::class,'storeSchedule']
        )->name('doctors.schedules.store');

        Route::delete(
            'doctor-schedules/{schedule}',
            [DoctorController::class,'deleteSchedule']
        )->name('doctor-schedules.destroy');

        Route::resource(
            'doctor-schedules',
            DoctorScheduleController::class
        );

        /*
        |--------------------------------------------------------------------------
        | Artikel
        |--------------------------------------------------------------------------
        */

        Route::resource('articles', AdminArticleController::class);

        Route::put(
            'articles/{id}/publish',
            [AdminArticleController::class,'publish']
        )->name('articles.publish');

        Route::put(
            'articles/{id}/draft',
            [AdminArticleController::class,'draft']
        )->name('articles.draft');

        /*
        |--------------------------------------------------------------------------
        | Booking
        |--------------------------------------------------------------------------
        */

        Route::resource('bookings', AdminBookingController::class)
            ->only([
                'index',
                'show',
                'destroy'
            ]);

        Route::put(
            'bookings/{booking}/confirm',
            [AdminBookingController::class,'confirm']
        )->name('bookings.confirm');

        Route::put(
            'bookings/{booking}/complete',
            [AdminBookingController::class,'complete']
        )->name('bookings.complete');

        Route::put(
            'bookings/{booking}/cancel',
            [AdminBookingController::class,'cancel']
        )->name('bookings.cancel');


Route::get(
    'bookings/pdf/monthly',
    [BookingPdfController::class,'monthly']
)->name('bookings.pdf.monthly');
/*
|--------------------------------------------------------------------------
| PDF Booking Bulanan
|--------------------------------------------------------------------------
*/


});


/*
|--------------------------------------------------------------------------
| DOCTOR
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:doctor'])
    ->prefix('doctor')
    ->name('doctor.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [DoctorDashboardController::class, 'index']
        )->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Artikel Saya
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'articles',
            DoctorArticleController::class
        );

        /*
        |--------------------------------------------------------------------------
        | Booking Saya
        |--------------------------------------------------------------------------
        */

        Route::get(
            'bookings',
            [DoctorBookingController::class, 'index']
        )->name('bookings.index');

        Route::get(
            'bookings/{booking}',
            [DoctorBookingController::class, 'show']
        )->name('bookings.show');

        Route::put(
            'bookings/{booking}/confirm',
            [DoctorBookingController::class, 'confirm']
        )->name('bookings.confirm');

        Route::put(
            'bookings/{booking}/complete',
            [DoctorBookingController::class, 'complete']
        )->name('bookings.complete');

        /*
        |--------------------------------------------------------------------------
        | Jadwal Praktik Saya
        |--------------------------------------------------------------------------
        */

        Route::get(
            'schedules',
            [DoctorPracticeScheduleController::class, 'index']
        )->name('schedules.index');

        Route::get(
            'schedules/create',
            [DoctorPracticeScheduleController::class, 'create']
        )->name('schedules.create');

        Route::post(
            'schedules',
            [DoctorPracticeScheduleController::class, 'store']
        )->name('schedules.store');

        Route::get(
            'schedules/{schedule}/edit',
            [DoctorPracticeScheduleController::class, 'edit']
        )->name('schedules.edit');

        Route::put(
            'schedules/{schedule}',
            [DoctorPracticeScheduleController::class, 'update']
        )->name('schedules.update');

        Route::delete(
            'schedules/{schedule}',
            [DoctorPracticeScheduleController::class, 'destroy']
        )->name('schedules.destroy');

        /*
|--------------------------------------------------------------------------
| PDF Booking Bulanan
|--------------------------------------------------------------------------
*/

Route::get(
    'bookings/pdf/monthly',
    [DoctorBookingPdfController::class, 'monthly']
)->name('bookings.pdf.monthly');

    });
