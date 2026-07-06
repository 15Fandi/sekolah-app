@extends('layouts.dashboard')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">

        <h1 class="text-3xl font-bold text-gray-800">
            Kelola Akun Dokter
        </h1>

        <p class="text-gray-500 mt-2">
            Hubungkan data dokter dengan akun login sistem.
        </p>

    </div>

    {{-- Informasi Dokter --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-8">

        <div class="bg-blue-600 text-white px-6 py-4">

            <h2 class="text-xl font-semibold">
                Informasi Dokter
            </h2>

        </div>

        <div class="p-6 grid md:grid-cols-2 gap-6">

            <div>

                <label class="text-sm text-gray-500">
                    Nama Dokter
                </label>

                <div class="font-semibold text-lg">
                    {{ $doctor->name }}
                </div>

            </div>

            <div>

                <label class="text-sm text-gray-500">
                    Spesialisasi
                </label>

                <div class="font-semibold">
                    {{ $doctor->specialization }}
                </div>

            </div>

            <div>

                <label class="text-sm text-gray-500">
                    Kategori
                </label>

                <div>
                    {{ $doctor->category }}
                </div>

            </div>

            <div>

                <label class="text-sm text-gray-500">
                    Pengalaman
                </label>

                <div>
                    {{ $doctor->experience }}
                </div>

            </div>

        </div>

    </div>

    @if(!$doctor->user)

    {{-- FORM BUAT AKUN --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <div class="bg-green-600 text-white px-6 py-4">

            <h2 class="text-xl font-semibold">
                Buat Akun Login Dokter
            </h2>

        </div>

        <form
            action="{{ route('admin.doctors.account.store',$doctor->id) }}"
            method="POST"
            class="p-6 space-y-6">

            @csrf

            <div>

                <label class="block mb-2 font-medium">
                    Email Login
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full border rounded-xl px-4 py-3"
                    required>

            </div>

            <div class="flex gap-3">

                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">

                    Simpan Akun

                </button>

                <a
                    href="{{ route('admin.doctors.index') }}"
                    class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-xl">

                    Kembali

                </a>

            </div>

        </form>

    </div>

    @else

    {{-- AKUN SUDAH ADA --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

        <div class="bg-indigo-600 text-white px-6 py-4">

            <h2 class="text-xl font-semibold">
                Akun Login Dokter
            </h2>

        </div>

        <div class="p-6">

            <div class="grid md:grid-cols-2 gap-6 mb-8">

                <div>

                    <label class="text-sm text-gray-500">
                        Nama
                    </label>

                    <div class="font-semibold">

                        {{ $doctor->user->name }}

                    </div>

                </div>

                <div>

                    <label class="text-sm text-gray-500">
                        Email
                    </label>

                    <div>

                        {{ $doctor->user->email }}

                    </div>

                </div>

                <div>

                    <label class="text-sm text-gray-500">
                        Role
                    </label>

                    <div>

                        {{ ucfirst($doctor->user->role) }}

                    </div>

                </div>

            </div>

            <form
                action="{{ route('admin.doctors.account.reset-password',$doctor->id) }}"
                method="POST"
                class="space-y-5">

                @csrf
                @method('PUT')

                <div>

                    <label class="block mb-2 font-medium">

                        Password Baru

                    </label>

                    <input
                        type="password"
                        name="password"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                </div>

                <div>

                    <label class="block mb-2 font-medium">

                        Konfirmasi Password

                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        class="w-full border rounded-xl px-4 py-3"
                        required>

                </div>

                <div class="flex gap-3">

                    <button
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl">

                        Reset Password

                    </button>

                    <a
                        href="{{ route('admin.doctors.index') }}"
                        class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-xl">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

    @endif

</div>

@endsection