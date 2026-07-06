@extends('layouts.dashboard')

@section('content')

<div class="flex justify-between items-center mb-8">


<div>
    <h1 class="text-3xl font-bold">
        Kelola Dokter
    </h1>

    <p class="text-gray-500 mt-1">
        Manajemen data dokter Bio RX Clinic
    </p>
</div>

<a href="{{ route('admin.doctors.create') }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

    + Tambah Dokter

</a>


</div>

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
            <th class="p-4 text-left">Foto</th>
            <th class="p-4 text-left">Nama</th>
            <th class="p-4 text-left">Spesialisasi</th>
            <th class="p-4 text-left">Kategori</th>
            <th class="p-4 text-left">Login</th>
            <th class="p-4 text-left">Aksi</th>
        </tr>

    </thead>

    <tbody>

    @forelse($doctors as $doctor)

        <tr class="border-b hover:bg-gray-50 transition">

            <td class="p-4">

                @if($doctor->image)

                    <img
                        src="{{ asset('storage/'.$doctor->image) }}"
                        class="w-14 h-14 rounded-full object-cover">

                @else

                    <div class="w-14 h-14 bg-gray-200 rounded-full"></div>

                @endif

            </td>

            <td class="p-4 font-semibold">
                {{ $doctor->name }}
            </td>

            <td class="p-4">
                {{ $doctor->specialization }}
            </td>

            <td class="p-4">

                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm">
                    {{ $doctor->category }}
                </span>

            </td>

            <td class="px-6 py-4">

    @if($doctor->user)

        <span
            class="inline-flex items-center px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">

            ✅ Sudah Ada

        </span>

    @else

        <span
            class="inline-flex items-center px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">

            ❌ Belum Ada

        </span>

    @endif

</td>

            <td class="p-4 flex gap-2">

                <a
                    href="{{ route('admin.doctors.edit', $doctor->id) }}"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                    Edit

                </a>

                <form
                    action="{{ route('admin.doctors.destroy', $doctor->id) }}"
                    method="POST"
                    class="delete-form">

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                        Hapus

                    </button>

            
                    <a
    href="{{ route('admin.doctors.account',$doctor->id) }}"
    class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-2 rounded-lg text-sm">

    Kelola Akun

</a>
 
<a href="{{ route('admin.doctors.schedules',$doctor) }}"
    class="bg-indigo-600 text-white px-3 py-2 rounded-lg">
    Jadwal
</a>


                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="5" class="text-center py-10 text-gray-500">
                Belum ada data dokter
            </td>

        </tr>

    @endforelse

    </tbody>

</table>


</div>

<div class="mt-6">
    {{ $doctors->links() }}
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(form => {

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({
            title: 'Hapus Dokter?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

});

</script>

@endsection
