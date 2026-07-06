@extends('layouts.dashboard')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="flex justify-between items-center mb-6">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Booking Saya
            </h1>

            <p class="text-gray-500 mt-1">
                Daftar pasien yang melakukan booking.
            </p>
        </div>

    </div>

    @if(session('success'))

        <div class="mb-5 bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg">

            {{ session('success') }}

        </div>

    @endif

    {{-- Search --}}

    <div class="bg-white rounded-xl shadow p-5 mb-6">

        <form method="GET">

            <div class="flex gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama pasien..."
                    class="w-full border rounded-lg px-4 py-2">

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">

                    Cari

                </button>

            </div>

        </form>

    </div>

    <div class="bg-white rounded-2xl shadow p-6 mb-6">

    <form
        action="{{ route('doctor.bookings.pdf.monthly') }}"
        method="GET"
        class="flex flex-wrap gap-4 items-end">

        <div>

            <label class="block text-sm font-semibold mb-2">

                Bulan

            </label>

            <select
                name="month"
                class="border rounded-xl px-4 py-2">

                @for($i=1;$i<=12;$i++)

                    <option
                        value="{{ sprintf('%02d',$i) }}"
                        {{ request('month',date('m'))==sprintf('%02d',$i)?'selected':'' }}>

                        {{ DateTime::createFromFormat('!m',$i)->format('F') }}

                    </option>

                @endfor

            </select>

        </div>

        <div>

            <label class="block text-sm font-semibold mb-2">

                Tahun

            </label>

            <select
                name="year"
                class="border rounded-xl px-4 py-2">

                @for($y=date('Y');$y>=2024;$y--)

                    <option
                        value="{{ $y }}"
                        {{ request('year',date('Y'))==$y?'selected':'' }}>

                        {{ $y }}

                    </option>

                @endfor

            </select>

        </div>

        <button
            class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl">

            Export PDF Saya

        </button>

    </form>

</div>

    {{-- Table --}}

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>

                    <th class="p-4 text-left">
                        Pasien
                    </th>

                    <th class="p-4 text-left">
                        Tanggal
                    </th>

                    <th class="p-4 text-left">
                        Jam
                    </th>

                    <th class="p-4 text-left">
                        Keluhan
                    </th>

                    <th class="p-4 text-center">
                        Status
                    </th>

                    <th class="p-4 text-center">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($bookings as $booking)

                <tr class="border-t">

                    <td class="p-4">

                        <div class="font-semibold">

                            {{ $booking->patient_name }}

                        </div>

                        <div class="text-sm text-gray-500">

                            {{ $booking->phone }}

                        </div>

                    </td>

                    <td class="p-4">

                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}

                    </td>

                    <td class="p-4">

                        {{ $booking->booking_time }}

                    </td>

                    <td class="p-4">

                        {{ Str::limit($booking->complaint,40) }}

                    </td>

                    <td class="p-4 text-center">

                        @if($booking->status=='pending')

                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Pending
                            </span>

                        @elseif($booking->status=='confirmed')

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                                Confirmed
                            </span>

                        @elseif($booking->status=='completed')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Completed
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Cancelled
                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        <div class="flex flex-wrap gap-2 justify-center">

                            <a
                                href="{{ route('doctor.bookings.show',$booking->id) }}"
                                class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-2 rounded text-sm">

                                Detail

                            </a>

                            @if($booking->status=='pending')

                            <form
                                action="{{ route('doctor.bookings.confirm',$booking->id) }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <button
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm">

                                    Confirm

                                </button>

                            </form>

                            @endif

                            @if($booking->status!='completed')

                            <form
                                action="{{ route('doctor.bookings.complete',$booking->id) }}"
                                method="POST">

                                @csrf
                                @method('PUT')

                                <button
                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm">

                                    Selesai

                                </button>

                            </form>

                            @endif

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="6"
                        class="text-center p-10 text-gray-500">

                        Belum ada data booking.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-6">

        {{ $bookings->links() }}

    </div>

</div>

@endsection