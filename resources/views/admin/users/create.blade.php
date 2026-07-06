@extends('layouts.dashboard')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="flex items-center justify-between mb-8">

        <div>

            <h1 class="text-3xl font-bold">

                Tambah User

            </h1>

            <p class="text-gray-500 mt-1">

                Buat akun Admin atau Dokter

            </p>

        </div>

        <a
            href="{{ route('admin.users.index') }}"
            class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-xl">

            Kembali

        </a>

    </div>

    @if($errors->any())

    <div class="bg-red-100 text-red-700 rounded-xl p-5 mb-6">

        <ul class="list-disc ml-5">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

    @endif

    <form
        action="{{ route('admin.users.store') }}"
        method="POST"
        class="bg-white rounded-2xl shadow-lg p-8 space-y-6">

        @csrf

        <div>

            <label class="font-semibold">

                Nama

            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                class="w-full mt-2 border rounded-xl px-4 py-3">

        </div>

        <div>

            <label class="font-semibold">

                Email

            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full mt-2 border rounded-xl px-4 py-3">

        </div>

        <div>

            <label class="font-semibold">

                Password

            </label>

            <input
                type="password"
                name="password"
                class="w-full mt-2 border rounded-xl px-4 py-3">

        </div>

        <div>

            <label class="font-semibold">

                Role

            </label>

            <select
                name="role"
                id="role"
                class="w-full mt-2 border rounded-xl px-4 py-3">

                <option value="admin">

                    Admin

                </option>

                <option value="doctor">

                    Dokter

                </option>

            </select>

        </div>

        <div id="doctor-select">

            <label class="font-semibold">

                Hubungkan ke Dokter

            </label>

            <select
                name="doctor_id"
                class="w-full mt-2 border rounded-xl px-4 py-3">

                <option value="">

                    Pilih Dokter

                </option>

                @foreach($doctors as $doctor)

                    <option
                        value="{{ $doctor->id }}">

                        {{ $doctor->name }}
                        -
                        {{ $doctor->specialization }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="pt-4">

            <button
                class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl">

                Simpan User

            </button>

        </div>

    </form>

</div>

<script>

const role=document.getElementById('role');

const doctor=document.getElementById('doctor-select');

function toggleDoctor(){

    if(role.value=="doctor"){

        doctor.style.display="block";

    }else{

        doctor.style.display="none";

    }

}

toggleDoctor();

role.addEventListener('change',toggleDoctor);

</script>

@endsection