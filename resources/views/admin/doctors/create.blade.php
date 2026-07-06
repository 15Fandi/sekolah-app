@extends('layouts.dashboard')

@section('content')

<form method="POST" action="{{ route('admin.doctors.store') }}" enctype="multipart/form-data">
@csrf

<input type="text" name="name" placeholder="Nama Dokter" class="border p-2 w-full">

<input type="text" name="specialization" placeholder="Spesialisasi" class="border p-2 w-full">

<input type="text" name="category" placeholder="Kategori" class="border p-2 w-full">

<input type="file" name="image" class="border p-2 w-full">

<button class="bg-blue-600 text-white px-4 py-2 mt-4">
    Simpan
</button>

</form>

@endsection