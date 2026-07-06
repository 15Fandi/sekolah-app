@extends('layouts.dashboard')

@section('content')

<div class="flex items-center justify-between mb-8">

    <div>
        <h1 class="text-3xl font-bold">
            Detail Booking
        </h1>

        <p class="text-gray-500 mt-1">
            Informasi lengkap booking pasien
        </p>
    </div>

    <a href="{{ route('admin.bookings.index') }}"
        class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-xl">

        ← Kembali

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 text-green-700 px-5 py-4 rounded-xl mb-6">

    {{ session('success') }}

</div>

@endif

<div class="grid md:grid-cols-3 gap-8">

    {{-- ========================= --}}
    {{-- DATA PASIEN --}}
    {{-- ========================= --}}

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-bold mb-6">

            Data Pasien

        </h2>

        <div class="space-y-5">

            <div>

                <p class="text-sm text-gray-500">
                    Nama Pasien
                </p>

                <p class="font-semibold text-lg">
                    {{ $booking->patient_name }}
                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Nomor HP
                </p>

                <p class="font-semibold">
                    {{ $booking->phone }}
                </p>

            </div>

            <div>

                <p class="text-sm text-gray-500">
                    Email
                </p>

                <p class="font-semibold">
                    {{ $booking->email ?: '-' }}
                </p>

            </div>

        </div>

    </div>

    {{-- ========================= --}}
    {{-- DOKTER --}}
    {{-- ========================= --}}

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-bold mb-6">

            Dokter

        </h2>

        <div class="flex items-center gap-5">

            @if($booking->doctor->image)

                <img
                    src="{{ asset('storage/'.$booking->doctor->image) }}"
                    class="w-24 h-24 rounded-full object-cover">

            @else

                <div class="w-24 h-24 rounded-full bg-gray-200"></div>

            @endif

            <div>

                <h3 class="font-bold text-lg">

                    {{ $booking->doctor->name }}

                </h3>

                <p class="text-gray-500">

                    {{ $booking->doctor->specialization }}

                </p>

                <p class="text-sm text-blue-600 mt-2">

                    {{ $booking->doctor->category }}

                </p>

            </div>

        </div>

    </div>

    {{-- ========================= --}}
    {{-- STATUS --}}
    {{-- ========================= --}}

    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-xl font-bold mb-6">

            Status Booking

        </h2>

        @switch($booking->status)

            @case('pending')

            <div class="bg-yellow-100 text-yellow-700 px-4 py-3 rounded-xl text-center font-semibold">

                🟡 Pending

            </div>

            @break

            @case('confirmed')

            <div class="bg-blue-100 text-blue-700 px-4 py-3 rounded-xl text-center font-semibold">

                🔵 Confirmed

            </div>

            @break

            @case('completed')

            <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl text-center font-semibold">

                🟢 Completed

            </div>

            @break

            @case('cancelled')

            <div class="bg-red-100 text-red-700 px-4 py-3 rounded-xl text-center font-semibold">

                🔴 Cancelled

            </div>

            @break

        @endswitch

    </div>

</div>

{{-- ========================= --}}
{{-- JADWAL --}}
{{-- ========================= --}}

<div class="bg-white rounded-2xl shadow mt-8 p-8">

    <h2 class="text-xl font-bold mb-6">

        Jadwal Pemeriksaan

    </h2>

    <div class="grid md:grid-cols-3 gap-6">

        <div>

            <p class="text-gray-500 text-sm">
                Tanggal
            </p>

            <p class="font-semibold text-lg">

                {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}

            </p>

        </div>

        <div>

            <p class="text-gray-500 text-sm">
                Jam
            </p>

            <p class="font-semibold text-lg">

                {{ substr($booking->booking_time,0,5) }}

            </p>

        </div>

        <div>

            <p class="text-gray-500 text-sm">
                Dibuat
            </p>

            <p class="font-semibold">

                {{ $booking->created_at->format('d M Y H:i') }}

            </p>

        </div>

    </div>

</div>

{{-- ========================= --}}
{{-- KELUHAN --}}
{{-- ========================= --}}

<div class="bg-white rounded-2xl shadow mt-8 p-8">

    <h2 class="text-xl font-bold mb-5">

        Keluhan Pasien

    </h2>

    <div class="border rounded-xl p-5 bg-gray-50 leading-8">

        {{ $booking->complaint ?: 'Tidak ada keluhan yang ditulis.' }}

    </div>

</div>

{{-- ========================= --}}
{{-- AKSI --}}
{{-- ========================= --}}

<div class="bg-white rounded-2xl shadow mt-8 p-8">

    <h2 class="text-xl font-bold mb-6">

        Aksi Booking

    </h2>

    <div class="flex flex-wrap gap-3">

        @if($booking->status=='pending')

        <form method="POST"
            action="{{ route('admin.bookings.confirm',$booking->id) }}">

            @csrf
            @method('PUT')

            <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                Konfirmasi Booking

            </button>

        </form>

        @endif

        @if($booking->status=='confirmed')

        <form method="POST"
            action="{{ route('admin.bookings.complete',$booking->id) }}">

            @csrf
            @method('PUT')

            <button
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl">

                Selesaikan

            </button>

        </form>

        @endif

        @if($booking->status!='completed' && $booking->status!='cancelled')

        <form method="POST"
            action="{{ route('admin.bookings.cancel',$booking->id) }}">

            @csrf
            @method('PUT')

            <button
                class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl">

                Batalkan

            </button>

        </form>

        @endif

        <form
            action="{{ route('admin.bookings.destroy',$booking->id) }}"
            method="POST"
            class="delete-form">

            @csrf
            @method('DELETE')

            <button
                class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl">

                Hapus Booking

            </button>

        </form>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(form=>{

    form.addEventListener('submit',function(e){

        e.preventDefault();

        Swal.fire({

            title:'Hapus Booking?',

            text:'Data booking akan dihapus permanen.',

            icon:'warning',

            showCancelButton:true,

            confirmButtonText:'Ya, Hapus',

            cancelButtonText:'Batal'

        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>

@endsection