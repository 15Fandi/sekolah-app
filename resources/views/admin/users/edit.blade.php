@extends('layouts.dashboard')

@section('content')

<div class="max-w-3xl mx-auto">

<div class="flex justify-between items-center mb-8">

<div>

<h1 class="text-3xl font-bold">

Edit User

</h1>

<p class="text-gray-500">

Perbarui informasi user

</p>

</div>

<a
href="{{ route('admin.users.index') }}"
class="bg-gray-300 px-5 py-3 rounded-xl">

Kembali

</a>

</div>

<form
action="{{ route('admin.users.update',$user->id) }}"
method="POST"
class="bg-white rounded-2xl shadow-lg p-8 space-y-6">

@csrf

@method('PUT')

<div>

<label>Nama</label>

<input
type="text"
name="name"
value="{{ old('name',$user->name) }}"
class="w-full border rounded-xl p-3 mt-2">

</div>

<div>

<label>Email</label>

<input
type="email"
name="email"
value="{{ old('email',$user->email) }}"
class="w-full border rounded-xl p-3 mt-2">

</div>

<div>

<label>Password Baru</label>

<input
type="password"
name="password"
class="w-full border rounded-xl p-3 mt-2">

<p class="text-gray-500 text-sm mt-2">

Kosongkan jika tidak ingin mengganti password.

</p>

</div>

<div>

<label>Role</label>

<select
name="role"
id="role"
class="w-full border rounded-xl p-3 mt-2">

<option
value="admin"
@selected($user->role=="admin")>

Admin

</option>

<option
value="doctor"
@selected($user->role=="doctor")>

Dokter

</option>

</select>

</div>

<div id="doctor-select">

<label>Dokter</label>

<select
name="doctor_id"
class="w-full border rounded-xl p-3 mt-2">

<option value="">

Pilih Dokter

</option>

@foreach($doctors as $doctor)

<option
value="{{ $doctor->id }}"
@selected($user->doctor_id==$doctor->id)>

{{ $doctor->name }}

</option>

@endforeach

</select>

</div>

<button
class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl">

Update User

</button>

</form>

</div>

<script>

const role=document.getElementById('role');

const doctor=document.getElementById('doctor-select');

function toggleDoctor(){

doctor.style.display=(role.value=="doctor")?"block":"none";

}

toggleDoctor();

role.addEventListener('change',toggleDoctor);

</script>

@endsection