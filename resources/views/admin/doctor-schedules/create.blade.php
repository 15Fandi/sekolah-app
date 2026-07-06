@extends('layouts.dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold">
                Tambah Jadwal Dokter
            </h1>

            <p class="text-gray-500 mt-1">
                Tambahkan jadwal praktik dokter
            </p>

        </div>

        <a href="{{ route('admin.doctor-schedules.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-xl">

            Kembali

        </a>

    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <form
            action="{{ route('admin.doctor-schedules.store') }}"
            method="POST">

            @csrf

            {{-- Dokter --}}

            <div class="mb-6">

                <label class="font-semibold block mb-2">

                    Dokter

                </label>

                <select
                    name="doctor_id"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="">
                        -- Pilih Dokter --
                    </option>

                    @foreach($doctors as $doctor)

                        <option
                            value="{{ $doctor->id }}"
                            {{ old('doctor_id')==$doctor->id?'selected':'' }}>

                            {{ $doctor->name }}

                        </option>

                    @endforeach

                </select>

                @error('doctor_id')

                    <p class="text-red-500 mt-2">
                        {{ $message }}
                    </p>

                @enderror

            </div>

            {{-- Hari --}}

            <div class="mb-6">

                <label class="font-semibold block mb-2">

                    Hari Praktik

                </label>

                <select
                    name="day"
                    class="w-full border rounded-xl px-4 py-3">

                    @php

                        $days=[
                        'Senin',
                        'Selasa',
                        'Rabu',
                        'Kamis',
                        'Jumat',
                        'Sabtu',
                        'Minggu'
                        ];

                    @endphp

                    @foreach($days as $day)

                        <option
                            value="{{ $day }}"
                            {{ old('day')==$day?'selected':'' }}>

                            {{ $day }}

                        </option>

                    @endforeach

                </select>

            </div>

            {{-- Jam Mulai --}}

            <div class="mb-6">

                <label class="font-semibold block mb-2">

                    Jam Mulai

                </label>

                <input
                    type="time"
                    name="start_time"
                    value="{{ old('start_time') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- Jam Selesai --}}

            <div class="mb-6">

                <label class="font-semibold block mb-2">

                    Jam Selesai

                </label>

                <input
                    type="time"
                    name="end_time"
                    value="{{ old('end_time') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- Slot --}}

            <div class="mb-6">

                <label class="font-semibold block mb-2">

                    Durasi Slot

                </label>

                <select
                    name="slot_duration"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="15">15 Menit</option>

                    <option value="20">20 Menit</option>

                    <option value="30" selected>30 Menit</option>

                    <option value="60">60 Menit</option>

                </select>

            </div>

            {{-- Status --}}

            <div class="mb-8">

                <label class="inline-flex items-center">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        checked
                        class="mr-2">

                    Jadwal Aktif

                </label>

            </div>

            <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                Simpan Jadwal

            </button>

        </form>

    </div>

</div>

@endsection