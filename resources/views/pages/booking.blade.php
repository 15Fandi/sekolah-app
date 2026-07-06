<x-app-layout>

{{-- ========================================================= --}}
{{-- HERO --}}
{{-- ========================================================= --}}

<section class="relative overflow-hidden bg-gradient-to-r from-blue-700 via-blue-600 to-cyan-500">

    {{-- Background Decoration --}}
    <div class="absolute inset-0">
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-300/20 rounded-full blur-3xl"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-24">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            {{-- LEFT --}}
            <div>

                <span
                    class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-lg px-5 py-2 rounded-full text-white font-semibold">

                    🩺 Booking Online Bio RX Clinic

                </span>

                <h1 class="mt-7 text-5xl lg:text-6xl font-extrabold text-white leading-tight">

                    Booking Dokter
                    <br>

                    Cepat, Mudah,
                    <span class="text-cyan-200">
                        Tanpa Antre
                    </span>

                </h1>

                <p class="mt-7 text-blue-100 text-xl leading-relaxed">

                    Pilih dokter terbaik,
                    tentukan jadwal praktik,
                    kemudian lakukan booking hanya dalam beberapa langkah.

                </p>

                <div class="flex flex-wrap gap-4 mt-10">

                    <a href="#booking-form"
                       class="bg-white text-blue-700 px-7 py-4 rounded-2xl font-bold shadow-lg hover:scale-105 transition">

                        Booking Sekarang

                    </a>

                    <a href="{{ route('doctors') }}"
                       class="border-2 border-white text-white px-7 py-4 rounded-2xl font-bold hover:bg-white hover:text-blue-700 transition">

                        Lihat Dokter

                    </a>

                </div>

            </div>

            {{-- RIGHT --}}
            <div class="hidden lg:block">

                <img
                    src="https://images.unsplash.com/photo-1584515933487-779824d29309?q=80&w=1200"
                    class="rounded-[35px] shadow-2xl">

            </div>

        </div>

    </div>

</section>

{{-- ========================================================= --}}
{{-- STATISTIK --}}
{{-- ========================================================= --}}

<section class="-mt-12 relative z-20">

    <div class="max-w-6xl mx-auto px-6">

        <div class="grid md:grid-cols-4 gap-6">

            <div class="bg-white rounded-3xl shadow-xl p-7 text-center">

                <div class="text-5xl mb-3">
                    👨‍⚕️
                </div>

                <h2 class="text-3xl font-bold text-blue-700">

                    {{ $doctors->count() }}+

                </h2>

                <p class="text-gray-500 mt-2">
                    Dokter
                </p>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-7 text-center">

                <div class="text-5xl mb-3">
                    ⭐
                </div>

                <h2 class="text-3xl font-bold text-blue-700">

                    4.9

                </h2>

                <p class="text-gray-500 mt-2">

                    Rating Pasien

                </p>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-7 text-center">

                <div class="text-5xl mb-3">
                    🏥
                </div>

                <h2 class="text-3xl font-bold text-blue-700">

                    10+

                </h2>

                <p class="text-gray-500 mt-2">

                    Layanan Klinik

                </p>

            </div>

            <div class="bg-white rounded-3xl shadow-xl p-7 text-center">

                <div class="text-5xl mb-3">
                    ⏰
                </div>

                <h2 class="text-3xl font-bold text-blue-700">

                    24/7

                </h2>

                <p class="text-gray-500 mt-2">

                    Online Booking

                </p>

            </div>

        </div>

    </div>

</section>

{{-- ========================================================= --}}
{{-- LANGKAH BOOKING --}}
{{-- ========================================================= --}}

<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-14">

            <h2 class="text-4xl font-bold">

                Booking Dalam 3 Langkah

            </h2>

            <p class="text-gray-500 mt-4">

                Proses booking sangat mudah dan hanya membutuhkan beberapa menit.

            </p>

        </div>

        <div class="grid md:grid-cols-3 gap-8">

            <div class="bg-blue-50 rounded-3xl p-8 text-center hover:-translate-y-2 hover:shadow-xl transition">

                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto text-white text-2xl font-bold">

                    1

                </div>

                <h3 class="font-bold text-xl mt-6">

                    Pilih Dokter

                </h3>

                <p class="text-gray-500 mt-3">

                    Tentukan dokter sesuai kebutuhan Anda.

                </p>

            </div>

            <div class="bg-blue-50 rounded-3xl p-8 text-center hover:-translate-y-2 hover:shadow-xl transition">

                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto text-white text-2xl font-bold">

                    2

                </div>

                <h3 class="font-bold text-xl mt-6">

                    Pilih Jadwal

                </h3>

                <p class="text-gray-500 mt-3">

                    Pilih tanggal dan jam praktik yang tersedia.

                </p>

            </div>

            <div class="bg-blue-50 rounded-3xl p-8 text-center hover:-translate-y-2 hover:shadow-xl transition">

                <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto text-white text-2xl font-bold">

                    3

                </div>

                <h3 class="font-bold text-xl mt-6">

                    Datang ke Klinik

                </h3>

                <p class="text-gray-500 mt-3">

                    Datang sesuai jadwal tanpa perlu antre lama.

                </p>

            </div>

        </div>

    </div>

</section>


<div class="max-w-5xl mx-auto py-12 px-6">


    @if(session('success'))

        <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-xl mb-8">

            {{ session('success') }}

        </div>

    @endif

    @if ($errors->any())

        <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-xl mb-8">

            <ul class="list-disc ml-5">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form
        action="{{ route('booking.store') }}"
        method="POST"
        class="bg-white rounded-2xl shadow-xl p-8">

        @csrf

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <label class="font-semibold mb-2 block">

                    Dokter

                </label>

                <select
                    id="doctor_id"
                    name="doctor_id"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="">

                        Pilih Dokter

                    </option>

                    @foreach($doctors as $doctor)

                        <option
                            value="{{ $doctor->id }}"
                            @selected(old('doctor_id')==$doctor->id)>

                            {{ $doctor->name }}
                            -
                            {{ $doctor->specialization }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div>

                <label class="font-semibold mb-2 block">

                    Tanggal Booking

                </label>

                <input
                    id="booking_date"
                    type="date"
                    name="booking_date"
                    value="{{ old('booking_date') }}"
                    min="{{ date('Y-m-d') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

        </div>

        <div class="mt-8">

            <label class="font-semibold block mb-3">

                Pilih Jam Praktik

            </label>

            <div
                id="available-slots"
                class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">

                <div class="text-gray-400">

                    Silakan pilih dokter dan tanggal.

                </div>

            </div>

        </div>

        <input
            type="hidden"
            name="booking_time"
            id="booking_time">

        <hr class="my-8">

        <div class="grid md:grid-cols-2 gap-6">

            <div>

                <label class="font-semibold mb-2 block">

                    Nama Pasien

                </label>

                <input
                    type="text"
                    name="patient_name"
                    value="{{ old('patient_name') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <div>

                <label class="font-semibold mb-2 block">

                    Nomor HP

                </label>

                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <div>

                <label class="font-semibold mb-2 block">

                    Email

                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full border rounded-xl px-4 py-3">

            </div>

            <div class="md:col-span-2">

                <label class="font-semibold mb-2 block">

                    Keluhan

                </label>

                <textarea
                    name="complaint"
                    rows="5"
                    class="w-full border rounded-xl px-4 py-3">{{ old('complaint') }}</textarea>

            </div>

        </div>

        <button
            class="mt-8 w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-xl font-semibold text-lg transition">

            Booking Sekarang

        </button>

    </form>

</div>

<script>

const doctor=document.getElementById('doctor_id');

const date=document.getElementById('booking_date');

const slots=document.getElementById('available-slots');

const bookingTime=document.getElementById('booking_time');

doctor.addEventListener('change',loadSlots);

date.addEventListener('change',loadSlots);

function loadSlots(){

    if(!doctor.value || !date.value){

        slots.innerHTML='<div class="text-gray-400">Silakan pilih dokter dan tanggal.</div>';

        return;

    }

    fetch(`/booking/slots?doctor_id=${doctor.value}&date=${date.value}`)

    .then(res=>res.json())

    .then(data=>{

        slots.innerHTML='';

        bookingTime.value='';

        if(data.length===0){

            slots.innerHTML='<div class="text-red-500">Tidak ada jadwal tersedia.</div>';

            return;

        }

        data.forEach(time=>{

            let btn=document.createElement('button');

            btn.type='button';

            btn.innerHTML=time;

            btn.className='slot-btn border rounded-xl px-4 py-3 hover:bg-blue-600 hover:text-white transition';

            btn.onclick=function(){

                document.querySelectorAll('.slot-btn').forEach(b=>{

                    b.classList.remove('bg-blue-600','text-white');

                });

                btn.classList.add('bg-blue-600','text-white');

                bookingTime.value=time;

            }

            slots.appendChild(btn);

        });

    });

}

</script>

</x-app-layout>