@extends('layouts.dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

    <div class="flex justify-between items-center mb-8">

        <div>

            <h1 class="text-3xl font-bold">
                Edit Jadwal Dokter
            </h1>

            <p class="text-gray-500 mt-1">
                Perbarui jadwal praktik dokter
            </p>

        </div>

        <a href="{{ route('admin.doctor-schedules.index') }}"
           class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-3 rounded-xl">

            Kembali

        </a>

    </div>

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <form
            action="{{ route('admin.doctor-schedules.update',$schedule->id) }}"
            method="POST">

            @csrf
            @method('PUT')

            {{-- Dokter --}}

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Dokter

                </label>

                <select
                    name="doctor_id"
                    class="w-full border rounded-xl px-4 py-3">

                    @foreach($doctors as $doctor)

                    <option
                        value="{{ $doctor->id }}"
                        {{ old('doctor_id',$schedule->doctor_id)==$doctor->id?'selected':'' }}>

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

                <label class="block font-semibold mb-2">

                    Hari Praktik

                </label>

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

                <select
                    name="day"
                    class="w-full border rounded-xl px-4 py-3">

                    @foreach($days as $day)

                    <option
                        value="{{ $day }}"
                        {{ old('day',$schedule->day)==$day?'selected':'' }}>

                        {{ $day }}

                    </option>

                    @endforeach

                </select>

            </div>

            {{-- Jam Mulai --}}

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Jam Mulai

                </label>

                <input
                    type="time"
                    name="start_time"
                    value="{{ old('start_time',$schedule->start_time) }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- Jam Selesai --}}

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Jam Selesai

                </label>

                <input
                    type="time"
                    name="end_time"
                    value="{{ old('end_time',$schedule->end_time) }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            {{-- Slot --}}

            <div class="mb-6">

                <label class="block font-semibold mb-2">

                    Durasi Slot

                </label>

                <select
                    name="slot_duration"
                    class="w-full border rounded-xl px-4 py-3">

                    @foreach([15,20,30,60] as $slot)

                    <option
                        value="{{ $slot }}"
                        {{ old('slot_duration',$schedule->slot_duration)==$slot?'selected':'' }}>

                        {{ $slot }} Menit

                    </option>

                    @endforeach

                </select>

            </div>

            {{-- Status --}}

            <div class="mb-8">

                <label class="inline-flex items-center">

                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active',$schedule->is_active)?'checked':'' }}
                        class="mr-2">

                    Jadwal Aktif

                </label>

            </div>

            <div class="flex gap-3">

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                    Update Jadwal

                </button>

                <a
                    href="{{ route('admin.doctor-schedules.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-xl">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

@endsection