@extends('layouts.dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

<h1 class="text-3xl font-bold mb-8">

Tambah Jadwal Praktik

</h1>

<div class="bg-white rounded-2xl shadow-lg p-8">

<form
action="{{ route('doctor.schedules.store') }}"
method="POST">

@csrf

<label class="block mb-2 font-semibold">

Hari

</label>

<select
name="day"
class="w-full border rounded-xl px-4 py-3 mb-6">

@foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)

<option value="{{ $day }}">

{{ $day }}

</option>

@endforeach

</select>

<label class="block mb-2 font-semibold">

Jam Mulai

</label>

<input
type="time"
name="start_time"
class="w-full border rounded-xl px-4 py-3 mb-6">

<label class="block mb-2 font-semibold">

Jam Selesai

</label>

<input
type="time"
name="end_time"
class="w-full border rounded-xl px-4 py-3 mb-6">

<label class="block mb-2 font-semibold">

Durasi Slot

</label>

<select
name="slot_duration"
class="w-full border rounded-xl px-4 py-3 mb-6">

<option value="15">15 Menit</option>

<option value="20">20 Menit</option>

<option value="30">30 Menit</option>

<option value="60">60 Menit</option>

</select>

<label class="inline-flex items-center mb-8">

<input
type="checkbox"
name="is_active"
value="1"
checked
class="mr-2">

Aktif

</label>

<div class="flex gap-3">

<button
class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

Simpan

</button>

<a
href="{{ route('doctor.schedules.index') }}"
class="bg-gray-500 text-white px-6 py-3 rounded-xl">

Batal

</a>

</div>

</form>

</div>

</div>

@endsection