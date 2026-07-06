@extends('layouts.dashboard')

@section('content')

<div class="flex items-center justify-between mb-8">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Manajemen Booking
        </h1>

        <p class="text-gray-500 mt-1">
            Kelola seluruh booking pasien Bio RX Clinic
        </p>
    </div>

</div>

{{-- Flash Message --}}

@if(session('success'))

<div class="mb-6 bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl">

    {{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="mb-6 bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl">

    {{ session('error') }}

</div>

@endif

{{-- ===================================================== --}}
{{-- FILTER --}}
{{-- ===================================================== --}}

<form method="GET" class="bg-white rounded-2xl shadow p-6 mb-8">

    <div class="grid md:grid-cols-4 gap-4">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari pasien..."
            class="border rounded-xl px-4 py-3">

        <select
            name="doctor_id"
            class="border rounded-xl px-4 py-3">

            <option value="">Semua Dokter</option>

            @foreach($doctors as $doctor)

                <option
                    value="{{ $doctor->id }}"
                    @selected(request('doctor_id') == $doctor->id)>

                    {{ $doctor->name }}

                </option>

            @endforeach

        </select>

        <select
            name="status"
            class="border rounded-xl px-4 py-3">

            <option value="">Semua Status</option>

            <option value="pending" @selected(request('status')=='pending')>
                Pending
            </option>

            <option value="confirmed" @selected(request('status')=='confirmed')>
                Confirmed
            </option>

            <option value="completed" @selected(request('status')=='completed')>
                Completed
            </option>

            <option value="cancelled" @selected(request('status')=='cancelled')>
                Cancelled
            </option>

        </select>

        <input
            type="date"
            name="booking_date"
            value="{{ request('booking_date') }}"
            class="border rounded-xl px-4 py-3">

    </div>

    <div class="mt-5 flex gap-3">

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

            Filter

        </button>

        <a
            href="{{ route('admin.bookings.index') }}"
            class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-xl">

            Reset

        </a>

    </div>

</form>


<div class="bg-white rounded-2xl shadow p-6 mb-6">

    <form
        action="{{ route('admin.bookings.pdf.monthly') }}"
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

            Export PDF

        </button>

    </form>

</div>
{{-- ===================================================== --}}
{{-- TABLE --}}
{{-- ===================================================== --}}

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

<table class="w-full">

<thead class="bg-blue-600 text-white">

<tr>

    <th class="p-4 text-left">Status</th>

    <th class="p-4 text-left">Pasien</th>

    <th class="p-4 text-left">Dokter</th>

    <th class="p-4 text-left">Tanggal</th>

    <th class="p-4 text-left">Jam</th>

    <th class="p-4 text-center">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($booking as $item)

<tr class="border-b hover:bg-gray-50">

<td class="p-4">

    @if($item->status=='pending')

        <span class="px-3 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm">
            🟡 Pending
        </span>

    @elseif($item->status=='confirmed')

        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
            🔵 Confirmed
        </span>

    @elseif($item->status=='completed')

        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
            🟢 Completed
        </span>

    @else

        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
            🔴 Cancelled
        </span>

    @endif

</td>

<td class="p-4">

    <div class="font-semibold">

        {{ $item->patient_name }}

    </div>

    <div class="text-sm text-gray-500">

        {{ $item->phone }}

    </div>

</td>

<td class="p-4">

    {{ $item->doctor->name }}

</td>

<td class="p-4">

    {{ \Carbon\Carbon::parse($item->booking_date)->format('d M Y') }}

</td>

<td class="p-4">

    {{ \Carbon\Carbon::parse($item->booking_time)->format('H:i') }}

</td>

<td class="p-4">

<div class="flex flex-wrap justify-center gap-2">

<a
href="{{ route('admin.bookings.show',$item->id) }}"
class="bg-gray-700 hover:bg-gray-800 text-white px-3 py-2 rounded-lg text-sm">

Detail

</a>

@if($item->status=='pending')

<form
method="POST"
action="{{ route('admin.bookings.confirm',$item->id) }}">

@csrf
@method('PUT')

<button
class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm">

Confirm

</button>

</form>

@endif

@if($item->status=='confirmed')

<form
method="POST"
action="{{ route('admin.bookings.complete',$item->id) }}">

@csrf
@method('PUT')

<button
class="bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm">

Selesai

</button>

</form>

@endif

@if(!in_array($item->status,['completed','cancelled']))

<form
method="POST"
action="{{ route('admin.bookings.cancel',$item->id) }}">

@csrf
@method('PUT')

<button
class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-2 rounded-lg text-sm">

Batalkan

</button>

</form>

@endif

<form
method="POST"
action="{{ route('admin.bookings.destroy',$item->id) }}"
class="delete-form">

@csrf
@method('DELETE')

<button
class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm">

Hapus

</button>

</form>

</div>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center py-10 text-gray-500">

Belum ada data booking.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-6">

{{ $booking->links() }}

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(form=>{

form.addEventListener('submit',function(e){

e.preventDefault();

Swal.fire({

title:'Hapus Booking?',

text:'Data booking tidak dapat dikembalikan.',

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