@extends('layouts.admin.app')

@section('content')

<div class="mb-8">
{{-- 
<h1 class="text-3xl font-bold">
    Dashboard Admin
</h1> --}}

<p class="text-gray-500 mt-2">
    Dashboard Bio RX Clinic
</p>

</div>

<div class="grid lg:grid-cols-5 md:grid-cols-2 gap-6">

<div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">

    <div class="text-5xl mb-3">
        👨‍⚕️
    </div>

    <div class="text-3xl font-bold">
        {{ $totalDoctors }}
    </div>

    <div class="text-gray-500">
        Total Dokter
    </div>

</div>


<div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">

    <div class="text-5xl mb-3">
        📰
    </div>

    <div class="text-3xl font-bold">
        {{ $totalArticles }}
    </div>

    <div class="text-gray-500">
        Total Artikel
    </div>

</div>


<div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">

    <div class="text-5xl mb-3">
        👥
    </div>

    <div class="text-3xl font-bold">
        {{ $totalUsers }}
    </div>

    <div class="text-gray-500">
        Total User
    </div>

</div>


<div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">

    <div class="text-5xl mb-3">
        📝
    </div>

    <div class="text-3xl font-bold text-yellow-500">
        {{ $draftArticles }}
    </div>

    <div class="text-gray-500">
        Draft Artikel
    </div>

</div>


<div class="bg-white rounded-xl shadow p-6 hover:shadow-lg transition">

    <div class="text-5xl mb-3">
        ✅
    </div>

    <div class="text-3xl font-bold text-green-600">
        {{ $publishedArticles }}
    </div>

    <div class="text-gray-500">
        Published
    </div>

</div>





</div>

<div class="mt-10">

<h2 class="text-xl font-bold mb-5">
    Quick Action
</h2>

<div class="grid lg:grid-cols-4 gap-5">

    <a href="{{ route('admin.doctors.create') }}"
       class="bg-blue-600 text-white rounded-xl p-6 text-center hover:bg-blue-700 transition">

        <div class="text-4xl mb-3">👨‍⚕️</div>

        <div class="font-semibold">
            Tambah Dokter
        </div>

    </a>

    <a href="{{ route('doctor.articles.create') }}"
       class="bg-green-600 text-white rounded-xl p-6 text-center hover:bg-green-700 transition">

        <div class="text-4xl mb-3">📰</div>

        <div class="font-semibold">
            Tambah Artikel
        </div>

    </a>

    <a href="#"
       class="bg-purple-600 text-white rounded-xl p-6 text-center hover:bg-purple-700 transition">

        <div class="text-4xl mb-3">👥</div>

        <div class="font-semibold">
            Kelola User
        </div>

    </a>

    <a href="#"
       class="bg-orange-500 text-white rounded-xl p-6 text-center hover:bg-orange-600 transition">

        <div class="text-4xl mb-3">📅</div>

        <div class="font-semibold">
            Booking
        </div>

    </a>

</div>

</div>

<div class="grid lg:grid-cols-2 gap-6 mt-10">

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="font-bold text-lg mb-5">
        Artikel Terbaru
    </h2>

    @forelse($latestArticles as $article)

        <div class="border-b py-3">

            <div class="font-semibold">
                {{ $article->title }}
            </div>

            <div class="text-sm text-gray-500">
                {{ ucfirst($article->status) }}
            </div>

        </div>

    @empty

        <p class="text-gray-500">
            Belum ada artikel.
        </p>

    @endforelse

</div>

<div class="bg-white rounded-xl shadow p-6">

    <h2 class="font-bold text-lg mb-5">
        Dokter Terbaru
    </h2>

    @forelse($latestDoctors as $doctor)

        <div class="border-b py-3">

            <div class="font-semibold">
                {{ $doctor->name }}
            </div>

            <div class="text-sm text-gray-500">
                {{ $doctor->specialization }}
            </div>

        </div>

    @empty

        <p class="text-gray-500">
            Belum ada data dokter.
        </p>

    @endforelse

</div>

</div>


@endsection
