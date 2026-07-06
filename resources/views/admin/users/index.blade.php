@extends('layouts.dashboard')

@section('content')

<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-3xl font-bold">
            Manajemen User
        </h1>

        <p class="text-gray-500 mt-1">
            Kelola akun Admin dan Dokter
        </p>

    </div>

    <a
        href="{{ route('admin.users.create') }}"
        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl">

        + Tambah User

    </a>

</div>

@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">

    {{ session('success') }}

</div>

@endif

@if(session('error'))

<div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">

    {{ session('error') }}

</div>

@endif

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

    <div class="bg-white shadow rounded-2xl p-6">

        <p class="text-gray-500">

            Total User

        </p>

        <h2 class="text-3xl font-bold mt-2">

            {{ $users->total() }}

        </h2>

    </div>

    <div class="bg-blue-50 shadow rounded-2xl p-6">

        <p class="text-blue-600">

            Admin

        </p>

        <h2 class="text-3xl font-bold">

            {{ \App\Models\User::where('role','admin')->count() }}

        </h2>

    </div>

    <div class="bg-green-50 shadow rounded-2xl p-6">

        <p class="text-green-600">

            Dokter

        </p>

        <h2 class="text-3xl font-bold">

            {{ \App\Models\User::where('role','doctor')->count() }}

        </h2>

    </div>

    <div class="bg-purple-50 shadow rounded-2xl p-6">

        <p class="text-purple-600">

            Memiliki Akun Dokter

        </p>

        <h2 class="text-3xl font-bold">

            {{ \App\Models\User::whereNotNull('doctor_id')->count() }}

        </h2>

    </div>

</div>

<form method="GET" class="bg-white rounded-2xl shadow p-6 mb-8">

    <div class="flex gap-3">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau email..."
            class="w-full border rounded-xl px-4 py-3">

        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-6 rounded-xl">

            Cari

        </button>

        <a
            href="{{ route('admin.users.index') }}"
            class="bg-gray-300 hover:bg-gray-400 px-6 rounded-xl flex items-center">

            Reset

        </a>

    </div>

</form>

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

<table class="w-full">

<thead class="bg-blue-600 text-white">

<tr>

<th class="p-4">Nama</th>

<th>Email</th>

<th>Role</th>

<th>Dokter</th>

<th width="220">Aksi</th>

</tr>

</thead>

<tbody>

@forelse($users as $user)

<tr class="border-b hover:bg-gray-50">

<td class="p-4 font-semibold">

{{ $user->name }}

</td>

<td>

{{ $user->email }}

</td>

<td>

@if($user->role=="admin")

<span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">

Admin

</span>

@else

<span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">

Dokter

</span>

@endif

</td>

<td>

@if($user->doctor)

{{ $user->doctor->name }}

@else

<span class="text-gray-400">

-

</span>

@endif

</td>

<td>

<div class="flex gap-2 justify-center">

<a
href="{{ route('admin.users.edit',$user->id) }}"
class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

Edit

</a>

<form
method="POST"
action="{{ route('admin.users.destroy',$user->id) }}"
class="delete-form">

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

<td colspan="5" class="text-center py-10">

Belum ada user.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

<div class="mt-6">

{{ $users->links() }}

</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.querySelectorAll('.delete-form').forEach(form=>{

form.addEventListener('submit',function(e){

e.preventDefault();

Swal.fire({

title:'Hapus user?',

text:'Data akan dihapus permanen.',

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