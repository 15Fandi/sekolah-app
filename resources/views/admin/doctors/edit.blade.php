@extends('layouts.dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

<div class="bg-white shadow-lg rounded-2xl p-8">

    <h1 class="text-3xl font-bold mb-8">
        Edit Dokter
    </h1>

    <form
        action="{{ route('admin.doctors.update', $doctor->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="grid md:grid-cols-2 gap-6">

            <div>
                <label class="block mb-2 font-medium">
                    Nama Dokter
                </label>

                <input
                    type="text"
                    name="name"
                    value="{{ $doctor->name }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Spesialisasi
                </label>

                <input
                    type="text"
                    name="specialization"
                    value="{{ $doctor->specialization }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Kategori
                </label>

                <input
                    type="text"
                    name="category"
                    value="{{ $doctor->category }}"
                    class="w-full border rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Pengalaman
                </label>

                <input
                    type="text"
                    name="experience"
                    value="{{ $doctor->experience }}"
                    class="w-full border rounded-lg p-3">
            </div>

        </div>

        <div class="mt-6">

            <label class="block mb-2 font-medium">
                Jadwal Praktik
            </label>

            <input
                type="text"
                name="schedule"
                value="{{ $doctor->schedule }}"
                class="w-full border rounded-lg p-3">

        </div>

        <div class="mt-6">

            <label class="block mb-2 font-medium">
                Deskripsi
            </label>

            <textarea
                name="description"
                rows="5"
                class="w-full border rounded-lg p-3">{{ $doctor->description }}</textarea>

        </div>

        <div class="mt-6">

            <label class="block mb-2 font-medium">
                Foto Dokter
            </label>

            @if($doctor->image)

                <img
                    src="{{ asset('storage/' . $doctor->image) }}"
                    class="w-32 h-32 rounded-xl object-cover mb-4">

            @endif

            <input
                type="file"
                name="image"
                id="imageInput"
                class="w-full border rounded-lg p-3">

            <img
                id="preview"
                class="hidden mt-4 w-32 h-32 rounded-xl object-cover">

        </div>

        <div class="mt-8">

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                Update Dokter

            </button>

        </div>

    </form>

</div>


</div>

<script>

document.getElementById('imageInput').addEventListener('change', function(e){

    const file = e.target.files[0];

    if(file){

        const reader = new FileReader();

        reader.onload = function(event){

            const preview = document.getElementById('preview');

            preview.src = event.target.result;
            preview.classList.remove('hidden');

        }

        reader.readAsDataURL(file);
    }

});

</script>

@endsection
