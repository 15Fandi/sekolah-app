<x-app-layout>

<!-- ================= HERO PREMIUM ================= -->

<section class="relative overflow-hidden bg-gradient-to-br from-sky-900 via-blue-700 to-cyan-500 min-h-[90vh] flex items-center">

    <!-- Blur Background -->

    <div class="absolute inset-0 overflow-hidden">

        <div class="absolute -top-40 -left-40 w-[520px] h-[520px] bg-cyan-300 opacity-20 blur-3xl rounded-full"></div>

        <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-blue-300 opacity-20 blur-3xl rounded-full"></div>

    </div>

    <!-- Pattern -->

    <div class="absolute inset-0 opacity-10"
         style="background-image:radial-gradient(circle at 1px 1px,white 1px,transparent 0);
         background-size:35px 35px;">
    </div>

    <div class="relative max-w-7xl mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-20 items-center">

            <!-- LEFT -->

            <div data-aos="fade-right">

                <span class="inline-flex items-center gap-2 bg-white/15 backdrop-blur-md border border-white/20 rounded-full px-5 py-2 text-white">

                    🏥 Modern Healthcare Facility

                </span>

                <h1 class="mt-8 text-5xl lg:text-7xl font-extrabold leading-tight text-white">

                    Fasilitas

                    <span class="block text-cyan-200">

                        Bio RX Clinic

                    </span>

                </h1>

                <p class="mt-8 text-xl leading-9 text-blue-100 max-w-xl">

                    Kami menyediakan fasilitas kesehatan modern yang dirancang
                    untuk memberikan kenyamanan, keamanan, serta pengalaman
                    pelayanan terbaik bagi setiap pasien dan keluarga.

                </p>

                <div class="mt-10 flex flex-wrap gap-5">

                    <a href="{{ route('booking.create') }}"
                       class="bg-white text-blue-700 font-semibold px-8 py-4 rounded-xl shadow-xl hover:scale-105 transition">

                        Booking Sekarang

                    </a>

                    <a href="#fasilitas"
                       class="border border-white text-white px-8 py-4 rounded-xl hover:bg-white hover:text-blue-700 transition">

                        Jelajahi Fasilitas

                    </a>

                </div>

                <!-- Statistik -->

                <div class="grid grid-cols-3 gap-8 mt-16">

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            6+

                        </h3>

                        <p class="text-blue-100">

                            Fasilitas Utama

                        </p>

                    </div>

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            Modern

                        </h3>

                        <p class="text-blue-100">

                            Medical Equipment

                        </p>

                    </div>

                    <div>

                        <h3 class="text-4xl font-bold text-white">

                            100%

                        </h3>

                        <p class="text-blue-100">

                            Patient Comfort

                        </p>

                    </div>

                </div>

            </div>

            <!-- RIGHT -->

            <div class="hidden lg:block relative" data-aos="fade-left">

                <div class="relative">

                    <img
                        src="{{ asset('images/facilities-hero.png') }}"
                        onerror="this.src='https://placehold.co/700x760/f8fafc/2563eb?text=Bio+RX+Facilities'"
                        class="rounded-[40px] shadow-2xl">

                    <!-- Floating Card -->

                    <div class="absolute top-10 -right-10 bg-white rounded-3xl shadow-xl px-8 py-6">

                        <div class="text-center">

                            <div class="text-4xl">

                                🏥

                            </div>

                            <h3 class="font-bold mt-3">

                                Modern Clinic

                            </h3>

                            <p class="text-gray-500 text-sm">

                                Premium Facility

                            </p>

                        </div>

                    </div>

                    <!-- Floating Card -->

                    <div class="absolute bottom-10 -left-12 bg-white rounded-3xl shadow-xl p-6 w-72">

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center text-2xl">

                                ❤️

                            </div>

                            <div>

                                <h4 class="font-bold text-gray-800">

                                    Patient Comfort

                                </h4>

                                <p class="text-sm text-gray-500">

                                    Ruangan nyaman & steril

                                </p>

                            </div>

                        </div>

                    </div>

                    <!-- Floating Card -->

                    <div class="absolute top-1/2 -left-16 bg-white rounded-3xl shadow-xl px-6 py-5">

                        <div class="flex items-center gap-3">

                            <div class="text-3xl">

                                ⭐

                            </div>

                            <div>

                                <h3 class="font-bold">

                                    Healthcare Quality

                                </h3>

                                <p class="text-gray-500 text-sm">

                                    Professional Standard

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- GRID -->
<section class="pb-24 bg-slate-50">
<div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 lg:grid-cols-3 gap-8">

@php
$facilities = [

[
'title' => 'Ruang Konsultasi Dokter',
'desc' => 'Ruang privat dengan desain modern untuk konsultasi pasien.',
'img' => 'https://images.unsplash.com/photo-1580281657527-47f249e8f6e4'
],
[
'title' => 'Ruang Fisioterapi',
'desc' => 'Alat rehabilitasi modern untuk pemulihan pasien.',
'img' => 'https://images.unsplash.com/photo-1576765607924-3f7b8410a787'
],
[
'title' => 'Ruang Akupuntur',
'desc' => 'Terapi akupuntur dengan suasana tenang dan nyaman.',
'img' => 'https://images.unsplash.com/photo-1622253692010-333f2da6031d'
],
[
'title' => 'Laboratorium Klinik',
'desc' => 'Pemeriksaan cepat dan akurat dengan alat modern.',
'img' => 'https://images.unsplash.com/photo-1582719471384-894fbb16e074'
],
[
'title' => 'Ruang Wellness Therapy',
'desc' => 'Terapi holistik untuk keseimbangan tubuh dan pikiran.',
'img' => 'https://images.unsplash.com/photo-1545205597-3d9d02c29597'
],
[
'title' => 'Ruang Tindakan Medis',
'desc' => 'Ruangan steril untuk tindakan medis ringan.',
'img' => 'https://images.unsplash.com/photo-1586773860418-d37222d8fce3'
],

];
@endphp

@foreach($facilities as $item)

<div onclick="openModal('{{ $item['title'] }}','{{ $item['desc'] }}','{{ $item['img'] }}')"
class="cursor-pointer group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition hover:-translate-y-2">

<div class="overflow-hidden">

<img src="{{ $item['img'] }}"
class="w-full h-56 object-cover group-hover:scale-110 transition duration-700">

</div>

<div class="p-6">

<h3 class="text-xl font-bold">{{ $item['title'] }}</h3>

<p class="text-gray-500 mt-2">{{ $item['desc'] }}</p>

<p class="text-blue-600 mt-4 font-semibold">
Klik untuk detail →
</p>

</div>

</div>

@endforeach

</div>
</section>

<!-- MODAL -->
<div id="facilityModal"
class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">

<div class="bg-white rounded-3xl max-w-xl w-full overflow-hidden shadow-2xl">

<!-- IMAGE -->
<img id="modalImg" class="w-full h-64 object-cover">

<!-- CONTENT -->
<div class="p-6">

<h2 id="modalTitle" class="text-2xl font-bold"></h2>

<p id="modalDesc" class="text-gray-600 mt-3"></p>

<button onclick="closeModal()"
class="mt-6 bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700">
Tutup
</button>

</div>

</div>
</div>

<!-- SCRIPT -->
<script>

function openModal(title, desc, img)
{
document.getElementById('modalTitle').innerText = title;
document.getElementById('modalDesc').innerText = desc;
document.getElementById('modalImg').src = img;

document.getElementById('facilityModal').classList.remove('hidden');
}

function closeModal()
{
document.getElementById('facilityModal').classList.add('hidden');
}

</script>

</x-app-layout>