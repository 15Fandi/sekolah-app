@extends('layouts.dashboard')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>
        <h1 class="text-3xl font-bold">
            Jadwal Praktik Dokter
        </h1>

        <p class="text-gray-500 mt-1">
            Kelola jadwal praktik dokter Bio RX Clinic
        </p>
    </div>

    <a href="{{ route('admin.doctor-schedules.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        + Tambah Jadwal

    </a>

</div>

@if(session('success'))

<div class="mb-5 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">

    {{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="mb-5 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl">

    {{ session('error') }}

</div>

@endif

<form method="GET" class="mb-6">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari nama dokter..."
        class="w-full border rounded-xl px-4 py-3">

</form>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

<table class="w-full">

<thead class="bg-blue-600 text-white">

<tr>

    <th class="p-4 text-left">Dokter</th>

    <th class="p-4 text-left">Hari</th>

    <th class="p-4 text-left">Jam Praktik</th>

    <th class="p-4 text-left">Durasi Slot</th>

    <th class="p-4 text-left">Status</th>

    <th class="p-4 text-left">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($schedules as $schedule)

<tr class="border-b hover:bg-gray-50">

<td class="p-4 font-semibold">

    {{ $schedule->doctor->name }}

</td>

<td class="p-4">

    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">

        {{ $schedule->day }}

    </span>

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

<span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">

Aktif

</span>

@else

<span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">

Nonaktif

</span>

@endif

</td>

<td class="p-4 flex gap-2">

<a href="{{ route('admin.doctor-schedules.edit',$schedule->id) }}"
class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

Edit

</a>

<form
action="{{ route('admin.doctor-schedules.destroy',$schedule->id) }}"
method="POST"
class="delete-form">

@csrf
@method('DELETE')

<button
type="submit"
class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

Hapus

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center py-10 text-gray-500">

Belum ada jadwal praktik dokter.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-6">

{{ $schedules->links() }}

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(form=>{

form.addEventListener('submit',function(e){

e.preventDefault();

Swal.fire({

title:'Hapus Jadwal?',

text:'Data tidak dapat dikembalikan.',

icon:'warning',

showCancelButton:true,

confirmButtonText:'Ya',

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