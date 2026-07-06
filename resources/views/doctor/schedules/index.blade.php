@extends('layouts.dashboard')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-3xl font-bold">
            Jadwal Praktik Saya
        </h1>

        <p class="text-gray-500 mt-2">
            Kelola jadwal praktik Anda.
        </p>

    </div>

    <a
        href="{{ route('doctor.schedules.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        + Tambah Jadwal

    </a>

</div>

@if(session('success'))

<div class="mb-5 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">

<table class="w-full">

<thead class="bg-blue-600 text-white">

<tr>

<th class="p-4 text-left">Hari</th>

<th class="p-4 text-left">Jam Praktik</th>

<th class="p-4 text-left">Durasi</th>

<th class="p-4 text-left">Status</th>

<th class="p-4 text-center">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($schedules as $schedule)

<tr class="border-b hover:bg-gray-50">

<td class="p-4">

{{ $schedule->day }}

</td>

<td class="p-4">

{{ substr($schedule->start_time,0,5) }}

-

{{ substr($schedule->end_time,0,5) }}

</td>

<td class="p-4">

{{ $schedule->slot_duration }} Menit

</td>

<td class="p-4">

@if($schedule->is_active)

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">

Aktif

</span>

@else

<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">

Nonaktif

</span>

@endif

</td>

<td class="p-4">

<div class="flex gap-2 justify-center">

<a
href="{{ route('doctor.schedules.edit',$schedule->id) }}"
class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

Edit

</a>

<form
action="{{ route('doctor.schedules.destroy',$schedule->id) }}"
method="POST">

@csrf
@method('DELETE')

<button
class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

Hapus

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="5" class="text-center py-10 text-gray-500">

Belum ada jadwal praktik.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-6">

{{ $schedules->links() }}

</div>

@endsection