@extends('layouts.dashboard')

@section('content')

<div class="space-y-8">

    {{-- HEADER --}}

    <div class="flex flex-col lg:flex-row justify-between lg:items-center">

        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                <span class="text-blue-600">
                    {{ $doctor->name }}
                </span>

            </h1>

            <p class="text-gray-500 mt-2">

                {{ $doctor->specialization }}

            </p>

        </div>

        <div class="mt-4 lg:mt-0 text-right">

            <div class="text-gray-500">

                {{ now()->translatedFormat('l') }}

            </div>

            <div class="text-2xl font-bold">

                {{ now()->format('d M Y') }}

            </div>

        </div>
        @if($newBookings->count())

<div class="mb-6">

    <div class="bg-red-50 border border-red-200 rounded-xl p-5">

        <div class="flex items-center justify-between">

            <div>

                <h2 class="font-bold text-red-700 text-lg">

                    🔔 Booking Baru

                </h2>

                <p class="text-red-500">

                    Ada {{ $newBookings->count() }} booking yang menunggu konfirmasi.

                </p>

            </div>

        </div>

    </div>

</div>

@endif

@if($newBookings->count())

<div class="bg-white rounded-xl shadow mb-8">

    <div class="p-6 border-b">

        <h3 class="font-bold">

            Booking Terbaru

        </h3>

    </div>

    <table class="w-full">

        <thead class="bg-gray-50">

        <tr>

            <th class="p-3 text-left">Pasien</th>
            <th class="p-3 text-left">Tanggal</th>
            <th class="p-3 text-left">Jam</th>

        </tr>

        </thead>

        <tbody>

        @foreach($newBookings as $booking)

        <tr class="border-b">

            <td class="p-3">

                {{ $booking->patient_name }}

            </td>

            <td class="p-3">

                {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}

            </td>

            <td class="p-3">

                {{ substr($booking->booking_time,0,5) }}

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@endif

    </div>





    {{-- CARD STATISTIK --}}

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl shadow text-white p-6">

            <div class="text-sm opacity-80">

                Booking Hari Ini

            </div>

            <div class="text-4xl font-bold mt-3">

                {{ $todayBookings }}

            </div>

        </div>

        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl shadow text-white p-6">

            <div class="text-sm opacity-80">

                Pending

            </div>

            <div class="text-4xl font-bold mt-3">

                {{ $pendingBookings }}

            </div>

        </div>

        <div class="bg-gradient-to-r from-indigo-500 to-blue-500 rounded-2xl shadow text-white p-6">

            <div class="text-sm opacity-80">

                Confirmed

            </div>

            <div class="text-4xl font-bold mt-3">

                {{ $confirmedBookings }}

            </div>

        </div>

        <div class="bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl shadow text-white p-6">

            <div class="text-sm opacity-80">

                Completed

            </div>

            <div class="text-4xl font-bold mt-3">

                {{ $completedBookings }}

            </div>

        </div>

    </div>

        {{-- ========================================================= --}}
    {{-- PROFIL DOKTER & JADWAL HARI INI --}}
    {{-- ========================================================= --}}

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- PROFIL DOKTER --}}

        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-xl font-bold mb-5">

                Profil Dokter

            </h2>

            <div class="space-y-4">

                <div>

                    <div class="text-sm text-gray-500">

                        Nama

                    </div>

                    <div class="font-semibold">

                        {{ $doctor->name }}

                    </div>

                </div>

                <div>

                    <div class="text-sm text-gray-500">

                        Spesialis

                    </div>

                    <div class="font-semibold">

                        {{ $doctor->specialization }}

                    </div>

                </div>

                <div>

                    <div class="text-sm text-gray-500">

                        Kategori

                    </div>

                    <div>

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

                            {{ $doctor->category }}

                        </span>

                    </div>

                </div>

                <div>

                    <div class="text-sm text-gray-500">

                        Pengalaman

                    </div>

                    <div class="font-semibold">

                        {{ $doctor->experience ?? '-' }}

                    </div>

                </div>

            </div>

        </div>





        {{-- JADWAL HARI INI --}}

        <div class="bg-white rounded-2xl shadow p-6">

            <h2 class="text-xl font-bold mb-5">

                Jadwal Hari Ini

            </h2>

            @if($todaySchedule)

                <div class="space-y-4">

                    <div>

                        <div class="text-gray-500 text-sm">

                            Hari

                        </div>

                        <div class="font-semibold">

                            {{ $todaySchedule->day }}

                        </div>

                    </div>

                    <div>

                        <div class="text-gray-500 text-sm">

                            Jam Praktik

                        </div>

                        <div class="font-semibold text-lg text-blue-600">

                            {{ substr($todaySchedule->start_time,0,5) }}

                            -

                            {{ substr($todaySchedule->end_time,0,5) }}

                        </div>

                    </div>

                    <div>

                        <div class="text-gray-500 text-sm">

                            Durasi Slot

                        </div>

                        <div>

                            {{ $todaySchedule->slot_duration }} menit

                        </div>

                    </div>

                    <div>

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full">

                            Praktik Aktif

                        </span>

                    </div>

                </div>

            @else

                <div class="text-center py-10">

                    <div class="text-5xl">

                        📅

                    </div>

                    <p class="text-gray-500 mt-4">

                        Tidak ada jadwal praktik hari ini.

                    </p>

                </div>

            @endif

        </div>





        {{-- RINGKASAN --}}

        <div class="bg-gradient-to-r from-indigo-600 to-blue-600 rounded-2xl shadow text-white p-6">

            <h2 class="text-xl font-bold mb-6">

                Ringkasan Hari Ini

            </h2>

            <div class="space-y-5">

                <div class="flex justify-between">

                    <span>Total Booking</span>

                    <span class="font-bold">

                        {{ $todayBookings }}

                    </span>

                </div>

                <div class="flex justify-between">

                    <span>Pending</span>

                    <span class="font-bold">

                        {{ $pendingBookings }}

                    </span>

                </div>

                <div class="flex justify-between">

                    <span>Confirmed</span>

                    <span class="font-bold">

                        {{ $confirmedBookings }}

                    </span>

                </div>

                <div class="flex justify-between">

                    <span>Selesai</span>

                    <span class="font-bold">

                        {{ $completedBookings }}

                    </span>

                </div>

            </div>

        </div>

    </div>

<div class="bg-white rounded-xl shadow p-6 mb-8">

    <h2 class="font-bold mb-4">

        Statistik Pasien 7 Hari

    </h2>

    <canvas id="patientChart"></canvas>

</div>


<div class="bg-white rounded-xl shadow p-6">

    <h2 class="font-bold mb-4">

        Jadwal Praktik

    </h2>

    <table class="w-full">

        <thead>

        <tr>

            <th class="text-left p-2">Hari</th>

            <th class="text-left p-2">Jam</th>

        </tr>

        </thead>

        <tbody>

        @forelse($schedules as $schedule)

        <tr>

            <td class="p-2">

                {{ $schedule->day }}

            </td>

            <td class="p-2">

                {{ substr($schedule->start_time,0,5) }}

                -

                {{ substr($schedule->end_time,0,5) }}

            </td>

        </tr>

        @empty

        <tr>

            <td colspan="2" class="text-center py-4">

                Belum ada jadwal.

            </td>

        </tr>

        @endforelse

        </tbody>

    </table>

</div>


    {{-- ========================================================= --}}
{{-- BOOKING HARI INI --}}
{{-- ========================================================= --}}

<div class="bg-white rounded-2xl shadow">

    <div class="p-6 border-b">

        <h2 class="text-2xl font-bold">

            Booking Hari Ini

        </h2>

        <p class="text-gray-500 mt-1">

            Daftar pasien yang akan diperiksa hari ini.

        </p>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">Jam</th>

                    <th class="p-4 text-left">Pasien</th>

                    <th class="p-4 text-left">Telepon</th>

                    <th class="p-4 text-left">Keluhan</th>

                    <th class="p-4 text-center">Status</th>

                    <th class="p-4 text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

            @forelse($todayBookingList as $booking)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4 font-semibold">

                        {{ substr($booking->booking_time,0,5) }}

                    </td>

                    <td class="p-4">

                        {{ $booking->patient_name }}

                    </td>

                    <td class="p-4">

                        {{ $booking->phone }}

                    </td>

                    <td class="p-4">

                        {{ $booking->complaint ?: '-' }}

                    </td>

                    <td class="p-4 text-center">

                        @if($booking->status=='pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">

                                Pending

                            </span>

                        @elseif($booking->status=='confirmed')

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">

                                Confirmed

                            </span>

                        @elseif($booking->status=='completed')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

                                Completed

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

                                Cancelled

                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-2">

                            @if($booking->status=='pending')

                                <form method="POST"
                                      action="{{ route('doctor.bookings.confirm',$booking->id) }}">

                                    @csrf
                                    @method('PUT')

                                    <button
                                        class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg">

                                        Confirm

                                    </button>

                                </form>

                            @endif

                            @if($booking->status=='confirmed')

                                <form method="POST"
                                      action="{{ route('doctor.bookings.complete',$booking->id) }}">

                                    @csrf
                                    @method('PUT')

                                    <button
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg">

                                        Selesai

                                    </button>

                                </form>

                            @endif

                        </div>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="6" class="text-center py-10 text-gray-500">

                        Tidak ada booking hari ini.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx = document.getElementById('patientChart');

new Chart(ctx,{

type:'line',

data:{

labels:@json($chartLabels),

datasets:[{

label:'Pasien',

data:@json($chartData),

fill:false,

tension:0.4

}]

}

});

</script>

@endsection