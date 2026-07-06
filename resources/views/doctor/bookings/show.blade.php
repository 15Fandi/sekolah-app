@extends('layouts.dashboard')

@section('content')

<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                Detail Booking

            </h1>

            <p class="text-gray-500 mt-2">

                Informasi lengkap pasien.

            </p>

        </div>

        <a href="{{ route('doctor.bookings.index') }}"
           class="px-5 py-3 rounded-xl bg-gray-600 text-white">

            Kembali

        </a>

    </div>

    <div class="bg-white rounded-2xl shadow p-8">

        <div class="grid grid-cols-2 gap-8">

            <div>

                <label class="text-gray-500">

                    Nama Pasien

                </label>

                <h3 class="font-semibold text-lg">

                    {{ $booking->patient_name }}

                </h3>

            </div>

            <div>

                <label class="text-gray-500">

                    Nomor HP

                </label>

                <h3 class="font-semibold text-lg">

                    {{ $booking->phone }}

                </h3>

            </div>

            <div>

                <label class="text-gray-500">

                    Email

                </label>

                <h3 class="font-semibold text-lg">

                    {{ $booking->email ?: '-' }}

                </h3>

            </div>

            <div>

                <label class="text-gray-500">

                    Tanggal

                </label>

                <h3 class="font-semibold text-lg">

                    {{ \Carbon\Carbon::parse($booking->booking_date)->format('d F Y') }}

                </h3>

            </div>

            <div>

                <label class="text-gray-500">

                    Jam

                </label>

                <h3 class="font-semibold text-lg">

                    {{ $booking->booking_time }}

                </h3>

            </div>

            <div>

                <label class="text-gray-500">

                    Status

                </label>

                <div class="mt-2">

                    @if($booking->status=='pending')

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full">

                            Pending

                        </span>

                    @elseif($booking->status=='confirmed')

                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full">

                            Confirmed

                        </span>

                    @elseif($booking->status=='completed')

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">

                            Completed

                        </span>

                    @else

                        <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full">

                            Cancelled

                        </span>

                    @endif

                </div>

            </div>

        </div>

        <hr class="my-8">

        <div>

            <label class="text-gray-500">

                Keluhan Pasien

            </label>

            <div class="mt-3 p-5 bg-gray-50 rounded-xl">

                {{ $booking->complaint ?: '-' }}

            </div>

        </div>

        <div class="flex gap-4 mt-10">

            @if($booking->status=='pending')

                <form
                    method="POST"
                    action="{{ route('doctor.bookings.confirm',$booking->id) }}">

                    @csrf
                    @method('PUT')

                    <button
                        class="px-6 py-3 rounded-xl bg-blue-600 text-white">

                        Konfirmasi Booking

                    </button>

                </form>

            @endif

            @if($booking->status=='confirmed')

                <form
                    method="POST"
                    action="{{ route('doctor.bookings.complete',$booking->id) }}">

                    @csrf
                    @method('PUT')

                    <button
                        class="px-6 py-3 rounded-xl bg-green-600 text-white">

                        Pemeriksaan Selesai

                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

@endsection