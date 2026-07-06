@extends('layouts.dashboard')

@section('content')

<div class="container mx-auto px-6 py-6">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-3xl font-bold">
                Jadwal Dokter
            </h1>

            <p class="text-gray-500">

                {{ $doctor->name }}

                •

                {{ $doctor->specialization }}

            </p>

        </div>

        <a href="{{ route('admin.doctors.index') }}"
            class="bg-gray-500 text-white px-4 py-2 rounded">

            Kembali

        </a>

    </div>


    @if(session('success'))

        <div class="bg-green-100 text-green-700 p-4 rounded mb-5">

            {{ session('success') }}

        </div>

    @endif


    <div class="bg-white shadow rounded-lg p-6 mb-8">

        <h2 class="font-bold text-xl mb-5">

            Tambah Jadwal

        </h2>

        <form
            action="{{ route('admin.doctors.schedules.store',$doctor) }}"
            method="POST">

            @csrf

            <div class="grid md:grid-cols-5 gap-4">

                <select
                    name="day"
                    class="border rounded p-2">

                    <option>Monday</option>
                    <option>Tuesday</option>
                    <option>Wednesday</option>
                    <option>Thursday</option>
                    <option>Friday</option>
                    <option>Saturday</option>
                    <option>Sunday</option>

                </select>

                <input
                    type="time"
                    name="start_time"
                    class="border rounded p-2">

                <input
                    type="time"
                    name="end_time"
                    class="border rounded p-2">

                <input
                    type="number"
                    name="slot_duration"
                    value="30"
                    class="border rounded p-2">

                <button
                    class="bg-blue-600 text-white rounded">

                    Simpan

                </button>

            </div>

            <label class="flex items-center mt-4">

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    checked>

                <span class="ml-2">

                    Jadwal Aktif

                </span>

            </label>

        </form>

    </div>


    <div class="bg-white shadow rounded-lg">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">

                        Hari

                    </th>

                    <th class="p-4">

                        Mulai

                    </th>

                    <th class="p-4">

                        Selesai

                    </th>

                    <th class="p-4">

                        Durasi

                    </th>

                    <th class="p-4">

                        Status

                    </th>

                    <th class="p-4">

                        Aksi

                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($doctor->schedules as $schedule)

                <tr class="border-t">

                    <td class="p-4">

                        {{ $schedule->day }}

                    </td>

                    <td class="text-center">

                        {{ $schedule->start_time }}

                    </td>

                    <td class="text-center">

                        {{ $schedule->end_time }}

                    </td>

                    <td class="text-center">

                        {{ $schedule->slot_duration }} menit

                    </td>

                    <td class="text-center">

                        @if($schedule->is_active)

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded">

                                Aktif

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded">

                                Nonaktif

                            </span>

                        @endif

                    </td>

                    <td class="text-center">

                        <form
                            action="{{ route('admin.doctor-schedules.destroy',$schedule) }}"
                            method="POST">

                            @csrf

                            @method('DELETE')

                            <button
                                onclick="return confirm('Hapus jadwal?')"
                                class="bg-red-500 text-white px-3 py-2 rounded">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center p-6 text-gray-500">

                        Belum ada jadwal.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection